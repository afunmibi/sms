import { Head } from '@inertiajs/react';
import { useState } from 'react';
import AppLayout from '@/layouts/app-layout';
import { Card } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Link } from '@inertiajs/react';
import {
    Send,
    Users,
    MessageSquare,
    CreditCard,
    Settings,
    TrendingUp,
    Clock,
    CheckCircle,
    XCircle,
    BarChart3,
    FileText,
    Calendar,
    ArrowRight,
    Phone,
    Mail,
    Bell,
} from 'lucide-react';

const breadcrumbs = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];

export default function Dashboard() {
    const [stats] = useState({
        totalSent: 12543,
        delivered: 11876,
        failed: 234,
        pending: 433,
        deliveryRate: 94.6,
        credits: 1250,
        contacts: 3420,
        campaigns: 28,
    });

    const quickLinks = [
        {
            title: 'Send SMS',
            description: 'Send individual or bulk SMS messages',
            href: '/sms/send',
            icon: Send,
            color: 'bg-blue-500',
        },
        {
            title: 'Messages',
            description: 'View message history and status',
            href: '/sms/messages',
            icon: MessageSquare,
            color: 'bg-green-500',
        },
        {
            title: 'Contacts',
            description: 'Manage your contact list',
            href: '/sms/contacts',
            icon: Users,
            color: 'bg-purple-500',
        },
        {
            title: 'Campaigns',
            description: 'Create and manage campaigns',
            href: '/sms/campaigns',
            icon: BarChart3,
            color: 'bg-orange-500',
        },
        {
            title: 'Templates',
            description: 'Create reusable message templates',
            href: '/sms/templates',
            icon: FileText,
            color: 'bg-teal-500',
        },
        {
            title: 'Schedule',
            description: 'Schedule messages for later',
            href: '/sms/schedule',
            icon: Calendar,
            color: 'bg-indigo-500',
        },
        {
            title: 'Credits',
            description: 'Buy and manage SMS credits',
            href: '/sms/credits',
            icon: CreditCard,
            color: 'bg-yellow-500',
        },
        {
            title: 'Settings',
            description: 'Configure SMS gateway and preferences',
            href: '/sms/settings',
            icon: Settings,
            color: 'bg-gray-500',
        },
    ];

    const recentMessages = [
        { recipient: '+1234567890', message: 'Your verification code is 123456', status: 'delivered', date: '2 min ago' },
        { recipient: '+1987654321', message: 'Welcome to our service!', status: 'sent', date: '5 min ago' },
        { recipient: '+1122334455', message: 'Your appointment is confirmed', status: 'delivered', date: '10 min ago' },
        { recipient: '+1555666777', message: 'Your order has shipped', status: 'pending', date: '15 min ago' },
        { recipient: '+1888999000', message: 'Your password reset code...', status: 'failed', date: '20 min ago' },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Dashboard" />
            
            <div className="p-6 space-y-6">
                {/* Welcome Section */}
                <div className="flex justify-between items-center">
                    <div>
                        <h1 className="text-2xl font-bold">Welcome to SMS Dashboard</h1>
                        <p className="text-gray-500">Manage your SMS campaigns, contacts, and messages</p>
                    </div>
                    <Link href="/sms/send">
                        <Button className="flex items-center gap-2">
                            <Send className="w-4 h-4" />
                            Send SMS Now
                        </Button>
                    </Link>
                </div>

                {/* Stats Cards */}
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <Card className="p-4">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm text-gray-500">Total Sent</p>
                                <p className="text-2xl font-bold">{stats.totalSent.toLocaleString()}</p>
                            </div>
                            <div className="p-3 bg-blue-100 rounded-full">
                                <Send className="w-6 h-6 text-blue-600" />
                            </div>
                        </div>
                        <div className="mt-2 flex items-center text-sm">
                            <TrendingUp className="w-4 h-4 text-green-500 mr-1" />
                            <span className="text-green-500">+12%</span>
                            <span className="text-gray-500 ml-1">from last month</span>
                        </div>
                    </Card>

                    <Card className="p-4">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm text-gray-500">Delivered</p>
                                <p className="text-2xl font-bold">{stats.delivered.toLocaleString()}</p>
                            </div>
                            <div className="p-3 bg-green-100 rounded-full">
                                <CheckCircle className="w-6 h-6 text-green-600" />
                            </div>
                        </div>
                        <div className="mt-2 flex items-center text-sm">
                            <span className="text-green-500 font-medium">{stats.deliveryRate}%</span>
                            <span className="text-gray-500 ml-1">delivery rate</span>
                        </div>
                    </Card>

                    <Card className="p-4">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm text-gray-500">Failed</p>
                                <p className="text-2xl font-bold">{stats.failed.toLocaleString()}</p>
                            </div>
                            <div className="p-3 bg-red-100 rounded-full">
                                <XCircle className="w-6 h-6 text-red-600" />
                            </div>
                        </div>
                        <div className="mt-2 flex items-center text-sm">
                            <span className="text-red-500">{(stats.failed / stats.totalSent * 100).toFixed(1)}%</span>
                            <span className="text-gray-500 ml-1">failure rate</span>
                        </div>
                    </Card>

                    <Card className="p-4">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm text-gray-500">Pending</p>
                                <p className="text-2xl font-bold">{stats.pending.toLocaleString()}</p>
                            </div>
                            <div className="p-3 bg-yellow-100 rounded-full">
                                <Clock className="w-6 h-6 text-yellow-600" />
                            </div>
                        </div>
                        <div className="mt-2 flex items-center text-sm">
                            <span className="text-yellow-500">Processing</span>
                            <span className="text-gray-500 ml-1">in queue</span>
                        </div>
                    </Card>
                </div>

                {/* Quick Actions Grid */}
                <div>
                    <h2 className="text-lg font-semibold mb-4">Quick Actions</h2>
                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        {quickLinks.map((link) => (
                            <Link key={link.href} href={link.href}>
                                <Card className="p-4 hover:shadow-lg transition-shadow cursor-pointer h-full">
                                    <div className="flex items-start gap-3">
                                        <div className={`p-2 rounded-lg ${link.color}`}>
                                            <link.icon className="w-5 h-5 text-white" />
                                        </div>
                                        <div className="flex-1">
                                            <h3 className="font-semibold">{link.title}</h3>
                                            <p className="text-sm text-gray-500 mt-1">{link.description}</p>
                                        </div>
                                        <ArrowRight className="w-4 h-4 text-gray-400" />
                                    </div>
                                </Card>
                            </Link>
                        ))}
                    </div>
                </div>

                {/* Credit Balance & Quick Stats */}
                <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    {/* Credit Balance Card */}
                    <Card className="p-4 bg-gradient-to-r from-purple-500 to-indigo-600 text-white">
                        <div className="flex items-center justify-between">
                            <div className="flex items-center gap-4">
                                <div className="p-3 bg-white/20 rounded-full">
                                    <CreditCard className="w-8 h-8" />
                                </div>
                                <div>
                                    <p className="text-purple-100">Available Credits</p>
                                    <p className="text-3xl font-bold">{stats.credits.toLocaleString()}</p>
                                </div>
                            </div>
                        </div>
                        <div className="mt-4">
                            <Link href="/sms/credits">
                                <Button variant="secondary" className="w-full flex items-center justify-center gap-2">
                                    <CreditCard className="w-4 h-4" />
                                    Buy More Credits
                                </Button>
                            </Link>
                        </div>
                    </Card>

                    {/* Quick Stats */}
                    <Card className="p-4">
                        <h3 className="font-semibold mb-4">Quick Statistics</h3>
                        <div className="space-y-3">
                            <div className="flex justify-between items-center">
                                <div className="flex items-center gap-2">
                                    <Users className="w-4 h-4 text-gray-500" />
                                    <span className="text-sm">Total Contacts</span>
                                </div>
                                <span className="font-semibold">{stats.contacts.toLocaleString()}</span>
                            </div>
                            <div className="flex justify-between items-center">
                                <div className="flex items-center gap-2">
                                    <BarChart3 className="w-4 h-4 text-gray-500" />
                                    <span className="text-sm">Campaigns</span>
                                </div>
                                <span className="font-semibold">{stats.campaigns}</span>
                            </div>
                            <div className="flex justify-between items-center">
                                <div className="flex items-center gap-2">
                                    <MessageSquare className="w-4 h-4 text-gray-500" />
                                    <span className="text-sm">This Month</span>
                                </div>
                                <span className="font-semibold">8,932</span>
                            </div>
                            <div className="flex justify-between items-center">
                                <div className="flex items-center gap-2">
                                    <TrendingUp className="w-4 h-4 text-gray-500" />
                                    <span className="text-sm">Success Rate</span>
                                </div>
                                <span className="font-semibold text-green-500">94.6%</span>
                            </div>
                        </div>
                    </Card>

                    {/* Recent Messages */}
                    <Card className="p-4">
                        <div className="flex justify-between items-center mb-4">
                            <h3 className="font-semibold">Recent Messages</h3>
                            <Link href="/sms/messages">
                                <Button variant="ghost" size="sm">View All</Button>
                            </Link>
                        </div>
                        <div className="space-y-3">
                            {recentMessages.slice(0, 3).map((msg, index) => (
                                <div key={index} className="flex items-center justify-between">
                                    <div className="flex items-center gap-2">
                                        <Phone className="w-4 h-4 text-gray-400" />
                                        <span className="text-sm">{msg.recipient}</span>
                                    </div>
                                    <Badge variant={
                                        msg.status === 'delivered' ? 'default' :
                                        msg.status === 'sent' ? 'secondary' :
                                        msg.status === 'pending' ? 'outline' :
                                        'destructive'
                                    }>
                                        {msg.status}
                                    </Badge>
                                </div>
                            ))}
                        </div>
                    </Card>
                </div>

                {/* SMS Feature Overview */}
                <Card className="p-6">
                    <h3 className="text-lg font-semibold mb-4">SMS Management Features</h3>
                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div className="flex items-start gap-3">
                            <div className="p-2 bg-blue-100 rounded-lg">
                                <Send className="w-5 h-5 text-blue-600" />
                            </div>
                            <div>
                                <h4 className="font-medium">Single & Bulk SMS</h4>
                                <p className="text-sm text-gray-500">Send individual messages or bulk SMS to multiple recipients</p>
                            </div>
                        </div>
                        <div className="flex items-start gap-3">
                            <div className="p-2 bg-green-100 rounded-lg">
                                <Calendar className="w-5 h-5 text-green-600" />
                            </div>
                            <div>
                                <h4 className="font-medium">Scheduled Messages</h4>
                                <p className="text-sm text-gray-500">Schedule SMS to be sent at specific times</p>
                            </div>
                        </div>
                        <div className="flex items-start gap-3">
                            <div className="p-2 bg-purple-100 rounded-lg">
                                <FileText className="w-5 h-5 text-purple-600" />
                            </div>
                            <div>
                                <h4 className="font-medium">Message Templates</h4>
                                <p className="text-sm text-gray-500">Create reusable templates with variables</p>
                            </div>
                        </div>
                        <div className="flex items-start gap-3">
                            <div className="p-2 bg-orange-100 rounded-lg">
                                <Users className="w-5 h-5 text-orange-600" />
                            </div>
                            <div>
                                <h4 className="font-medium">Contact Groups</h4>
                                <p className="text-sm text-gray-500">Organize contacts into groups for targeted messaging</p>
                            </div>
                        </div>
                        <div className="flex items-start gap-3">
                            <div className="p-2 bg-teal-100 rounded-lg">
                                <BarChart3 className="w-5 h-5 text-teal-600" />
                            </div>
                            <div>
                                <h4 className="font-medium">Campaign Analytics</h4>
                                <p className="text-sm text-gray-500">Track delivery rates and campaign performance</p>
                            </div>
                        </div>
                        <div className="flex items-start gap-3">
                            <div className="p-2 bg-indigo-100 rounded-lg">
                                <CreditCard className="w-5 h-5 text-indigo-600" />
                            </div>
                            <div>
                                <h4 className="font-medium">Credit Management</h4>
                                <p className="text-sm text-gray-500">Track usage and purchase SMS credits</p>
                            </div>
                        </div>
                    </div>
                </Card>

                {/* Help & Support */}
                <Card className="p-4 bg-gray-50">
                    <div className="flex items-center justify-between">
                        <div className="flex items-center gap-4">
                            <div className="p-3 bg-blue-100 rounded-full">
                                <Bell className="w-6 h-6 text-blue-600" />
                            </div>
                            <div>
                                <h4 className="font-medium">Need Help?</h4>
                                <p className="text-sm text-gray-500">Check our documentation or contact support</p>
                            </div>
                        </div>
                        <div className="flex gap-2">
                            <Button variant="outline" size="sm">Documentation</Button>
                            <Button variant="outline" size="sm">Support</Button>
                        </div>
                    </div>
                </Card>
            </div>
        </AppLayout>
    );
}
