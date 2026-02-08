<?php

namespace App\Http\Controllers;

use App\Jobs\ImportContactsJob;
use App\Models\SmsContact;
use App\Models\SmsContactGroup;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ContactController extends Controller
{
    /**
     * List contacts
     */
    public function index(Request $request): JsonResponse
    {
        $user = Auth::user();
        
        $query = SmsContact::where('user_id', $user->id);

        // Apply filters
        if ($request->has('group_id')) {
            $query->whereHas('groups', function ($q) use ($request) {
                $q->where('sms_contact_groups.id', $request->get('group_id'));
            });
        }

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->has('opt_out')) {
            $query->where('opt_out', $request->get('opt_out'));
        }

        $perPage = min($request->get('per_page', 20), 100);
        $contacts = $query->orderBy('name')->paginate($perPage);

        return response()->json(['contacts' => $contacts]);
    }

    /**
     * Create contact
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'phone_number' => 'required|string|max:20|unique:sms_contacts,phone_number,NULL,id,user_id,' . Auth::id(),
                'name' => 'nullable|string|max:100',
                'email' => 'nullable|email|max:100',
                'tags' => 'nullable|array',
                'group_ids' => 'nullable|array',
            ]);

            $contact = SmsContact::create([
                'user_id' => Auth::id(),
                'phone_number' => $validated['phone_number'],
                'name' => $validated['name'] ?? null,
                'email' => $validated['email'] ?? null,
                'tags' => $validated['tags'] ?? null,
            ]);

            // Add to groups if specified
            if (!empty($validated['group_ids'])) {
                $contact->groups()->attach($validated['group_ids']);
            }

            return response()->json([
                'success' => true,
                'contact' => $contact,
            ], 201);

        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        }
    }

    /**
     * Update contact
     */
    public function update(Request $request, int $id): JsonResponse
    {
        try {
            $user = Auth::user();
            $contact = SmsContact::where('id', $id)
                ->where('user_id', $user->id)
                ->firstOrFail();

            $validated = $request->validate([
                'phone_number' => 'sometimes|string|max:20|unique:sms_contacts,phone_number,' . $id . ',id,user_id,' . $user->id,
                'name' => 'nullable|string|max:100',
                'email' => 'nullable|email|max:100',
                'tags' => 'nullable|array',
                'group_ids' => 'nullable|array',
                'opt_out' => 'nullable|boolean',
            ]);

            $contact->update($validated);

            // Sync groups if specified
            if (array_key_exists('group_ids', $validated)) {
                $contact->groups()->sync($validated['group_ids'] ?? []);
            }

            return response()->json([
                'success' => true,
                'contact' => $contact,
            ]);

        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        }
    }

    /**
     * Delete contact
     */
    public function destroy(int $id): JsonResponse
    {
        $user = Auth::user();
        $contact = SmsContact::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $contact->delete();

        return response()->json(['success' => true]);
    }

    /**
     * Import contacts from CSV
     */
    public function import(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'file' => 'required|file|mimes:csv,txt|max:10240', // 10MB max
                'group_id' => 'nullable|exists:sms_contact_groups,id',
            ]);

            $file = $validated['file'];
            $path = $file->store('imports');
            $groupId = $validated['group_id'] ?? 0;

            // Dispatch import job
            ImportContactsJob::dispatch(Auth::user(), $path, $groupId);

            return response()->json([
                'success' => true,
                'message' => 'Import started. You will be notified when complete.',
            ]);

        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Export contacts
     */
    public function export(Request $request): JsonResponse
    {
        $user = Auth::user();
        
        $contacts = SmsContact::where('user_id', $user->id)
            ->with('groups')
            ->get();

        // Generate CSV
        $csv = "Name,Phone Number,Email,Groups,Opt Out\n";
        
        foreach ($contacts as $contact) {
            $groups = $contact->groups->pluck('name')->implode(', ');
            $csv .= sprintf(
                '"%s","%s","%s","%s","%s"' . "\n",
                $contact->name ?? '',
                $contact->phone_number,
                $contact->email ?? '',
                $groups,
                $contact->opt_out ? 'Yes' : 'No'
            );
        }

        return response()->make($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="contacts.csv"',
        ]);
    }

    /**
     * List contact groups
     */
    public function groups(): JsonResponse
    {
        $user = Auth::user();
        
        $groups = SmsContactGroup::where('user_id', $user->id)
            ->withCount('contacts')
            ->get();

        return response()->json(['groups' => $groups]);
    }

    /**
     * Create contact group
     */
    public function storeGroup(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:100',
                'description' => 'nullable|string',
            ]);

            $group = SmsContactGroup::create([
                'user_id' => Auth::id(),
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
            ]);

            return response()->json([
                'success' => true,
                'group' => $group,
            ], 201);

        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        }
    }

    /**
     * Add contacts to group
     */
    public function addToGroup(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'group_id' => 'required|exists:sms_contact_groups,id',
                'contact_ids' => 'required|array',
                'contact_ids.*' => 'exists:sms_contacts,id',
            ]);

            $user = Auth::user();
            $group = SmsContactGroup::where('id', $validated['group_id'])
                ->where('user_id', $user->id)
                ->firstOrFail();

            // Verify all contacts belong to user
            $contacts = SmsContact::whereIn('id', $validated['contact_ids'])
                ->where('user_id', $user->id)
                ->get();

            $group->contacts()->syncWithoutDetaching($contacts->pluck('id'));

            return response()->json([
                'success' => true,
                'added_count' => $contacts->count(),
            ]);

        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        }
    }
}
