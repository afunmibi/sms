import { Head } from '@inertiajs/react';
import { useState } from 'react';
import AppLayout from '@/layouts/app-layout';
import { Card } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Badge } from '@/components/ui/badge';
import {
    Search,
    Filter,
    Download,
    Phone,
    Clock,
    CheckCircle,
    XCircle,
    Send,
    Calendar,
    Eye,
} from 'lucide-react';

const breadcrumbs = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Messages', href: '/sms/messages' },
];

export default function SmsMessages() {
    const [filter, setFilter] = useState('all');
    const [searchTerm, setSearchTerm] = useState('');

    const messages = [
        { id: 1, recipient: '+1234567890', message: 'Your verification code is 123456', status: 'delivered', gateway: 'Twilio', date: '2024-01-15 10:30', cost: 0.01 },
        { id: 2, recipient: '+1987654321', message: 'Welcome to our service!', status: 'sent', gateway: 'Twilio', date: '2024-01-15 10:25', cost: 0.01 },
        { id: 3, recipient: '+1122334455', message: 'Your appointment is confirmed', status: 'delivered', gateway: 'Vonage', date: '2024-01-15 10:20', cost: 0.01 },
        { id: 4, recipient: '+1555666777', message: 'Your order has shipped', status: 'pending', gateway: 'Twilio', date: '2024-01-15 10:15', cost: 0.01 },
        { id: 5, recipient: '+1888999000', message: 'Your password reset code...', status: 'failed', gateway: 'Vonage', date: '2024-01-15 10:10', cost: 0.01 },
    ];

    const stats = {
        total: 12543,
        delivered: 11876,
        sent: 234,
        failed: 433,
        pending: 0,
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Messages" />
            
            <div className="p-6 space-y-6">
                {/* Header */}
                <div className="flex justify-between items-center">
                    <div>
                        <h1 className="text-2xl font-bold">Messages</h1>
                        <p className="text-gray-500">View and manage your message history</p>
                    </div>
                    <Button>
                        <Download className="w-4 h-4 mr-2" />
                        Export
                    </Button>
                </div>

                {/* Stats */}
                <div className="grid grid-cols-2 md:grid-cols-5 gap-4">
                    {[
                        { label: 'Total', value: stats.total, color: 'bg-gray-100' },
                        { label: 'Delivered', value: stats.delivered, color: 'bg-green-100' },
                        { label: 'Sent', value: stats.sent, color: 'bg-blue-100' },
                        { label: 'Failed', value: stats.failed, color: 'bg-red-100' },
                        { label: 'Pending', value: stats.pending, color: 'bg-yellow-100' },
                    ].map((stat, idx) => (
                        <Card key={idx} className="p-3">
                            <p className="text-sm text-gray-500">{stat.label}</p>
                            <p className="text-xl font-bold">{stat.value.toLocaleString()}</p>
                        </Card>
                    ))}
                </div>

                {/* Filters */}
                <Card className="p-4">
                    <div className="flex flex-wrap gap-4 items-center">
                        <div className="relative flex-1 min-w-64">
                            <Search className="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" />
                            <Input
                                placeholder="Search messages..."
                                value={searchTerm}
                                onChange={(e) => setSearchTerm(e.target.value)}
                                className="pl-10"
                            />
                        </div>
                        <div className="flex gap-2">
                            {['all', 'delivered', 'sent', 'pending', 'failed'].map((f) => (
                                <Button
                                    key={f}
                                    variant={filter === f ? 'default' : 'outline'}
                                    size="sm"
                                    onClick={() => setFilter(f)}
                                >
                                    {f.charAt(0).toUpperCase() + f.slice(1)}
                                </Button>
                            ))}
                        </div>
                        <Button variant="outline">
                            <Filter className="w-4 h-4 mr-2" />
                            More Filters
                        </Button>
                    </div>
                </Card>

                {/* Messages Table */}
                <Card className="p-4">
                    <div className="overflow-x-auto">
                        <table className="w-full">
                            <thead>
                                <tr className="text-left text-sm text-gray-500 border-b">
                                    <th className="pb-3 font-medium">Recipient</th>
                                    <th className="pb-3 font-medium">Message</th>
                                    <th className="pb-3 font-medium">Status</th>
                                    <th className="pb-3 font-medium">Gateway</th>
                                    <th className="pb-3 font-medium">Date</th>
                                    <th className="pb-3 font-medium">Cost</th>
                                    <th className="pb-3 font-medium">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                {messages.map((msg) => (
                                    <tr key={msg.id} className="border-b last:border-0">
                                        <td className="py-3">
                                            <div className="flex items-center gap-2">
                                                <Phone className="w-4 h-4 text-gray-400" />
                                                {msg.recipient}
                                            </div>
                                        </td>
                                        <td className="py-3">
                                            <span className="truncate max-w-xs block">{msg.message}</span>
                                        </td>
                                        <td className="py-3">
                                            <Badge variant={
                                                msg.status === 'delivered' ? 'default' :
                                                msg.status === 'sent' ? 'secondary' :
                                                msg.status === 'pending' ? 'outline' :
                                                'destructive'
                                            }>
                                                {msg.status}
                                            </Badge>
                                        </td>
                                        <td className="py-3 text-sm text-gray-500">{msg.gateway}</td>
                                        <td className="py-3 text-sm text-gray-500">{msg.date}</td>
                                        <td className="py-3 text-sm">${msg.cost.toFixed(2)}</td>
                                        <td className="py-3">
                                            <Button variant="ghost" size="sm">
                                                <Eye className="w-4 h-4" />
                                            </Button>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>

                    <div className="flex justify-between items-center mt-4 pt-4 border-t">
                        <span className="text-sm text-gray-500">Showing 1-5 of {stats.total.toLocaleString()} messages</span>
                        <div className="flex gap-2">
                            <Button variant="outline" size="sm">Previous</Button>
                            <Button variant="outline" size="sm">Next</Button>
                        </div>
                    </div>
                </Card>
            </div>
        </AppLayout>
    );
}
