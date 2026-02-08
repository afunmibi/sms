import { Head } from '@inertiajs/react';
import { useState } from 'react';
import AppLayout from '@/layouts/app-layout';
import { Card } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Input } from '@/components/ui/input';
import { Textarea } from '@/components/ui/textarea';
import {
    Calendar,
    Clock,
    Send,
    Edit,
    Trash2,
    Play,
    Pause,
    Plus,
} from 'lucide-react';

const breadcrumbs = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Schedule', href: '/sms/schedule' },
];

export default function SmsSchedule() {
    const scheduledMessages = [
        { id: 1, message: 'Flash sale starts in 1 hour!', recipients: 5000, scheduledFor: '2024-01-20 10:00', status: 'scheduled' },
        { id: 2, message: 'Happy New Year! Special discount...', recipients: 3000, scheduledFor: '2024-01-01 00:00', status: 'sent' },
        { id: 3, message: 'Weekend sale reminder', recipients: 4500, scheduledFor: '2024-01-27 09:00', status: 'scheduled' },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Scheduled Messages" />
            
            <div className="p-6 space-y-6">
                {/* Header */}
                <div className="flex justify-between items-center">
                    <div>
                        <h1 className="text-2xl font-bold">Scheduled Messages</h1>
                        <p className="text-gray-500">Manage your scheduled SMS campaigns</p>
                    </div>
                    <Button>
                        <Plus className="w-4 h-4 mr-2" />
                        Schedule New
                    </Button>
                </div>

                {/* Stats */}
                <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <Card className="p-4">
                        <div className="flex items-center gap-3">
                            <div className="p-2 bg-blue-100 rounded-lg">
                                <Calendar className="w-6 h-6 text-blue-600" />
                            </div>
                            <div>
                                <p className="text-sm text-gray-500">Scheduled</p>
                                <p className="text-xl font-bold">5</p>
                            </div>
                        </div>
                    </Card>
                    <Card className="p-4">
                        <div className="flex items-center gap-3">
                            <div className="p-2 bg-green-100 rounded-lg">
                                <Send className="w-6 h-6 text-green-600" />
                            </div>
                            <div>
                                <p className="text-sm text-gray-500">Sent This Month</p>
                                <p className="text-xl font-bold">12</p>
                            </div>
                        </div>
                    </Card>
                    <Card className="p-4">
                        <div className="flex items-center gap-3">
                            <div className="p-2 bg-purple-100 rounded-lg">
                                <Clock className="w-6 h-6 text-purple-600" />
                            </div>
                            <div>
                                <p className="text-sm text-gray-500">Pending</p>
                                <p className="text-xl font-bold">3</p>
                            </div>
                        </div>
                    </Card>
                </div>

                {/* Scheduled Messages List */}
                <Card className="p-4">
                    <h3 className="font-semibold mb-4">Scheduled Messages</h3>
                    <div className="space-y-4">
                        {scheduledMessages.map((msg) => (
                            <div key={msg.id} className="flex items-center justify-between p-4 border rounded-lg hover:bg-gray-50">
                                <div className="flex items-center gap-4">
                                    <div className="p-2 bg-gray-100 rounded-lg">
                                        <Calendar className="w-5 h-5 text-gray-600" />
                                    </div>
                                    <div>
                                        <p className="font-medium">{msg.message}</p>
                                        <div className="flex items-center gap-2 text-sm text-gray-500">
                                            <Clock className="w-4 h-4" />
                                            {msg.scheduledFor}
                                            <span>•</span>
                                            {msg.recipients.toLocaleString()} recipients
                                        </div>
                                    </div>
                                </div>
                                <div className="flex items-center gap-3">
                                    <Badge variant={msg.status === 'sent' ? 'default' : 'secondary'}>
                                        {msg.status}
                                    </Badge>
                                    <div className="flex gap-1">
                                        <Button variant="ghost" size="sm">
                                            <Edit className="w-4 h-4" />
                                        </Button>
                                        <Button variant="ghost" size="sm">
                                            <Trash2 className="w-4 h-4 text-red-500" />
                                        </Button>
                                    </div>
                                </div>
                            </div>
                        ))}
                    </div>
                </Card>
            </div>
        </AppLayout>
    );
}
