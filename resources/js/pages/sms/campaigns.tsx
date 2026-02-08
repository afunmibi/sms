import { Head } from '@inertiajs/react';
import { useState } from 'react';
import AppLayout from '@/layouts/app-layout';
import { Card } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import {
    Plus,
    BarChart3,
    Calendar,
    Users,
    TrendingUp,
    Clock,
    CheckCircle,
    XCircle,
    Play,
    Pause,
    Eye,
    Edit,
    Trash2,
} from 'lucide-react';

const breadcrumbs = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Campaigns', href: '/sms/campaigns' },
];

export default function SmsCampaigns() {
    const campaigns = [
        { id: 1, name: 'New Year Promo', status: 'completed', sent: 5000, delivered: 4850, failed: 150, deliveryRate: 97, scheduled: '2024-01-01', created: '2023-12-28' },
        { id: 2, name: 'Welcome Series', status: 'active', sent: 1200, delivered: 1150, failed: 50, deliveryRate: 95.8, scheduled: null, created: '2024-01-10' },
        { id: 3, name: 'Flash Sale', status: 'scheduled', sent: 0, delivered: 0, failed: 0, deliveryRate: 0, scheduled: '2024-01-20', created: '2024-01-15' },
        { id: 4, name: 'Newsletter Q1', status: 'draft', sent: 0, delivered: 0, failed: 0, deliveryRate: 0, scheduled: null, created: '2024-01-14' },
        { id: 5, name: 'Customer Survey', status: 'paused', sent: 2500, delivered: 2400, failed: 100, deliveryRate: 96, scheduled: null, created: '2024-01-08' },
    ];

    const stats = {
        total: 28,
        active: 5,
        completed: 18,
        scheduled: 3,
        draft: 2,
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Campaigns" />
            
            <div className="p-6 space-y-6">
                {/* Header */}
                <div className="flex justify-between items-center">
                    <div>
                        <h1 className="text-2xl font-bold">Campaigns</h1>
                        <p className="text-gray-500">Create and manage SMS campaigns</p>
                    </div>
                    <Button>
                        <Plus className="w-4 h-4 mr-2" />
                        New Campaign
                    </Button>
                </div>

                {/* Stats */}
                <div className="grid grid-cols-2 md:grid-cols-5 gap-4">
                    <Card className="p-3">
                        <p className="text-sm text-gray-500">Total Campaigns</p>
                        <p className="text-xl font-bold">{stats.total}</p>
                    </Card>
                    <Card className="p-3">
                        <p className="text-sm text-gray-500">Active</p>
                        <p className="text-xl font-bold text-green-500">{stats.active}</p>
                    </Card>
                    <Card className="p-3">
                        <p className="text-sm text-gray-500">Completed</p>
                        <p className="text-xl font-bold text-blue-500">{stats.completed}</p>
                    </Card>
                    <Card className="p-3">
                        <p className="text-sm text-gray-500">Scheduled</p>
                        <p className="text-xl font-bold text-purple-500">{stats.scheduled}</p>
                    </Card>
                    <Card className="p-3">
                        <p className="text-sm text-gray-500">Drafts</p>
                        <p className="text-xl font-bold text-gray-500">{stats.draft}</p>
                    </Card>
                </div>

                {/* Campaigns List */}
                <Card className="p-4">
                    <div className="overflow-x-auto">
                        <table className="w-full">
                            <thead>
                                <tr className="text-left text-sm text-gray-500 border-b">
                                    <th className="pb-3 font-medium">Campaign</th>
                                    <th className="pb-3 font-medium">Status</th>
                                    <th className="pb-3 font-medium">Sent</th>
                                    <th className="pb-3 font-medium">Delivered</th>
                                    <th className="pb-3 font-medium">Failed</th>
                                    <th className="pb-3 font-medium">Delivery Rate</th>
                                    <th className="pb-3 font-medium">Scheduled</th>
                                    <th className="pb-3 font-medium">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                {campaigns.map((campaign) => (
                                    <tr key={campaign.id} className="border-b last:border-0">
                                        <td className="py-3">
                                            <p className="font-medium">{campaign.name}</p>
                                            <p className="text-xs text-gray-500">Created {campaign.created}</p>
                                        </td>
                                        <td className="py-3">
                                            <Badge variant={
                                                campaign.status === 'completed' ? 'default' :
                                                campaign.status === 'active' ? 'secondary' :
                                                campaign.status === 'scheduled' ? 'outline' :
                                                campaign.status === 'paused' ? 'destructive' :
                                                'secondary'
                                            }>
                                                {campaign.status}
                                            </Badge>
                                        </td>
                                        <td className="py-3">{campaign.sent.toLocaleString()}</td>
                                        <td className="py-3">{campaign.delivered.toLocaleString()}</td>
                                        <td className="py-3 text-red-500">{campaign.failed.toLocaleString()}</td>
                                        <td className="py-3">
                                            <div className="flex items-center gap-2">
                                                <TrendingUp className="w-4 h-4 text-green-500" />
                                                {campaign.deliveryRate}%
                                            </div>
                                        </td>
                                        <td className="py-3 text-sm text-gray-500">
                                            {campaign.scheduled || '-'}
                                        </td>
                                        <td className="py-3">
                                            <div className="flex gap-1">
                                                <Button variant="ghost" size="sm">
                                                    <Eye className="w-4 h-4" />
                                                </Button>
                                                <Button variant="ghost" size="sm">
                                                    <Edit className="w-4 h-4" />
                                                </Button>
                                                {campaign.status === 'active' && (
                                                    <Button variant="ghost" size="sm">
                                                        <Pause className="w-4 h-4" />
                                                    </Button>
                                                )}
                                                {campaign.status === 'paused' && (
                                                    <Button variant="ghost" size="sm">
                                                        <Play className="w-4 h-4" />
                                                    </Button>
                                                )}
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
                </Card>
            </div>
        </AppLayout>
    );
}
