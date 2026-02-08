import { Head } from '@inertiajs/react';
import { useState } from 'react';
import AppLayout from '@/layouts/app-layout';
import { Card } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Badge } from '@/components/ui/badge';
import {
    Search,
    Plus,
    Upload,
    Download,
    MoreVertical,
    Phone,
    Mail,
    Users,
    Trash2,
    Edit,
    Eye,
} from 'lucide-react';

const breadcrumbs = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Contacts', href: '/sms/contacts' },
];

export default function SmsContacts() {
    const [searchTerm, setSearchTerm] = useState('');

    const contacts = [
        { id: 1, name: 'John Doe', phone: '+1234567890', email: 'john@example.com', groups: ['VIP', 'Customers'], tags: ['active'], opt_out: false },
        { id: 2, name: 'Jane Smith', phone: '+1987654321', email: 'jane@example.com', groups: ['Customers'], tags: ['new'], opt_out: false },
        { id: 3, name: 'Bob Wilson', phone: '+1122334455', email: 'bob@example.com', groups: ['VIP'], tags: ['premium'], opt_out: true },
        { id: 4, name: 'Alice Brown', phone: '+1555666777', email: 'alice@example.com', groups: ['Customers', 'Newsletter'], tags: ['active'], opt_out: false },
    ];

    const groups = [
        { id: 1, name: 'VIP', count: 45 },
        { id: 2, name: 'Customers', count: 234 },
        { id: 3, name: 'Newsletter', count: 189 },
        { id: 4, name: 'New Signups', count: 67 },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Contacts" />
            
            <div className="p-6 space-y-6">
                {/* Header */}
                <div className="flex justify-between items-center">
                    <div>
                        <h1 className="text-2xl font-bold">Contacts</h1>
                        <p className="text-gray-500">Manage your contact list and groups</p>
                    </div>
                    <div className="flex gap-3">
                        <Button variant="outline">
                            <Upload className="w-4 h-4 mr-2" />
                            Import
                        </Button>
                        <Button variant="outline">
                            <Download className="w-4 h-4 mr-2" />
                            Export
                        </Button>
                        <Button>
                            <Plus className="w-4 h-4 mr-2" />
                            Add Contact
                        </Button>
                    </div>
                </div>

                <div className="grid grid-cols-1 lg:grid-cols-4 gap-6">
                    {/* Sidebar - Groups */}
                    <div className="space-y-4">
                        <Card className="p-4">
                            <h3 className="font-semibold mb-3">Contact Groups</h3>
                            <div className="space-y-2">
                                {groups.map((group) => (
                                    <div key={group.id} className="flex items-center justify-between p-2 hover:bg-gray-50 rounded cursor-pointer">
                                        <div className="flex items-center gap-2">
                                            <Users className="w-4 h-4 text-gray-500" />
                                            <span className="text-sm">{group.name}</span>
                                        </div>
                                        <Badge variant="secondary">{group.count}</Badge>
                                    </div>
                                ))}
                            </div>
                        </Card>
                        
                        <Card className="p-4">
                            <h3 className="font-semibold mb-3">Quick Stats</h3>
                            <div className="space-y-2">
                                <div className="flex justify-between">
                                    <span className="text-sm text-gray-500">Total Contacts</span>
                                    <span className="font-semibold">535</span>
                                </div>
                                <div className="flex justify-between">
                                    <span className="text-sm text-gray-500">Opted Out</span>
                                    <span className="font-semibold text-red-500">23</span>
                                </div>
                                <div className="flex justify-between">
                                    <span className="text-sm text-gray-500">Active</span>
                                    <span className="font-semibold text-green-500">512</span>
                                </div>
                            </div>
                        </Card>
                    </div>

                    {/* Main Content - Contacts Table */}
                    <div className="lg:col-span-3">
                        <Card className="p-4">
                            <div className="flex justify-between items-center mb-4">
                                <div className="relative w-64">
                                    <Search className="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" />
                                    <Input
                                        placeholder="Search contacts..."
                                        value={searchTerm}
                                        onChange={(e) => setSearchTerm(e.target.value)}
                                        className="pl-10"
                                    />
                                </div>
                                <div className="flex gap-2">
                                    <Button variant="outline" size="sm">Filter</Button>
                                    <Button variant="outline" size="sm">Sort</Button>
                                </div>
                            </div>

                            <div className="overflow-x-auto">
                                <table className="w-full">
                                    <thead>
                                        <tr className="text-left text-sm text-gray-500 border-b">
                                            <th className="pb-3 font-medium">Name</th>
                                            <th className="pb-3 font-medium">Phone</th>
                                            <th className="pb-3 font-medium">Email</th>
                                            <th className="pb-3 font-medium">Groups</th>
                                            <th className="pb-3 font-medium">Status</th>
                                            <th className="pb-3 font-medium">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {contacts.map((contact) => (
                                            <tr key={contact.id} className="border-b last:border-0">
                                                <td className="py-3">
                                                    <div className="flex items-center gap-3">
                                                        <div className="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                                            <span className="text-sm font-medium text-blue-600">
                                                                {contact.name.charAt(0)}
                                                            </span>
                                                        </div>
                                                        <span className="font-medium">{contact.name}</span>
                                                    </div>
                                                </td>
                                                <td className="py-3">
                                                    <div className="flex items-center gap-2">
                                                        <Phone className="w-4 h-4 text-gray-400" />
                                                        {contact.phone}
                                                    </div>
                                                </td>
                                                <td className="py-3">
                                                    <div className="flex items-center gap-2">
                                                        <Mail className="w-4 h-4 text-gray-400" />
                                                        <span className="text-sm text-gray-500">{contact.email}</span>
                                                    </div>
                                                </td>
                                                <td className="py-3">
                                                    <div className="flex gap-1">
                                                        {contact.groups.slice(0, 2).map((group, idx) => (
                                                            <Badge key={idx} variant="secondary" className="text-xs">
                                                                {group}
                                                            </Badge>
                                                        ))}
                                                        {contact.groups.length > 2 && (
                                                            <Badge variant="secondary" className="text-xs">
                                                                +{contact.groups.length - 2}
                                                            </Badge>
                                                        )}
                                                    </div>
                                                </td>
                                                <td className="py-3">
                                                    {contact.opt_out ? (
                                                        <Badge variant="destructive">Opted Out</Badge>
                                                    ) : (
                                                        <Badge variant="default">Active</Badge>
                                                    )}
                                                </td>
                                                <td className="py-3">
                                                    <div className="flex gap-1">
                                                        <Button variant="ghost" size="sm">
                                                            <Eye className="w-4 h-4" />
                                                        </Button>
                                                        <Button variant="ghost" size="sm">
                                                            <Edit className="w-4 h-4" />
                                                        </Button>
                                                        <Button variant="ghost" size="sm">
                                                            <Trash2 className="w-4 h-4 text-red-500" />
                                                        </Button>
                                                    </div>
                                                </td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>

                            <div className="flex justify-between items-center mt-4 pt-4 border-t">
                                <span className="text-sm text-gray-500">Showing 1-4 of 535 contacts</span>
                                <div className="flex gap-2">
                                    <Button variant="outline" size="sm">Previous</Button>
                                    <Button variant="outline" size="sm">Next</Button>
                                </div>
                            </div>
                        </Card>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
