import { Head } from '@inertiajs/react';
import { useState } from 'react';
import AppLayout from '@/layouts/app-layout';
import { Card } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import {
    Dialog,
    DialogContent,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import {
    BarChart,
    Bar,
    XAxis,
    YAxis,
    CartesianGrid,
    Tooltip,
    ResponsiveContainer,
    LineChart,
    Line,
} from 'recharts';
import {
    Send,
    CreditCard,
    TrendingUp,
    Clock,
    CheckCircle,
    XCircle,
    Users,
    MessageSquare,
} from 'lucide-react';

const breadcrumbs = [
    {
        title: 'SMS Dashboard',
        href: '/sms/dashboard',
    },
];

// Sample statistics data
const stats = {
    totalSent: 12543,
    delivered: 11876,
    failed: 234,
    pending: 433,
    deliveryRate: 94.6,
    todaySent: 342,
    weekSent: 2156,
    monthSent: 8932,
};

// Sample chart data
const dailyStats = [
    { date: 'Mon', sent: 320, delivered: 305, failed: 15 },
    { date: 'Tue', sent: 380, delivered: 365, failed: 15 },
    { date: 'Wed', sent: 410, delivered: 390, failed: 20 },
    { date: 'Thu', sent: 390, delivered: 375, failed: 15 },
    { date: 'Fri', sent: 450, delivered: 435, failed: 15 },
    { date: 'Sat', sent: 280, delivered: 270, failed: 10 },
    { date: 'Sun', sent: 210, delivered: 200, failed: 10 },
];

const monthlyStats = [
    { month: 'Jan', sent: 2340, delivered: 2200, failed: 140 },
    { month: 'Feb', sent: 2890, delivered: 2750, failed: 140 },
    { month: 'Mar', sent: 3200, delivered: 3050, failed: 150 },
    { month: 'Apr', sent: 3100, delivered: 2950, failed: 150 },
    { month: 'May', sent: 3560, delivered: 3400, failed: 160 },
    { month: 'Jun', sent: 3890, delivered: 3720, failed: 170 },
];

export default function SmsDashboard() {
    const [showQuickSend, setShowQuickSend] = useState(false);
    const [messageData, setMessageData] = useState({
        recipient: '',
        message: '',
        template: '',
    });

    const handleSendMessage = () => {
        console.log('Sending message:', messageData);
        setShowQuickSend(false);
        setMessageData({ recipient: '', message: '', template: '' });
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="SMS Dashboard" />
            
            <div className="p-6 space-y-6">
                {/* Header Section */}
                <div className="flex justify-between items-center">
                    <div>
                        <h1 className="text-2xl font-bold">SMS Dashboard</h1>
                        <p className="text-gray-500">Overview of your SMS messaging activity</p>
                    </div>
                    <div className="flex gap-3">
                        <Dialog open={showQuickSend} onOpenChange={setShowQuickSend}>
                            <DialogTrigger asChild>
                                <Button className="flex items-center gap-2">
                                    <Send className="w-4 h-4" />
                                    Send SMS
                                </Button>
                            </DialogTrigger>
                            <DialogContent className="max-w-md">
                                <DialogHeader>
                                    <DialogTitle>Send Quick SMS</DialogTitle>
                                </DialogHeader>
                                <div className="space-y-4 py-4">
                                    <div className="space-y-2">
                                        <Label htmlFor="recipient">Recipient Phone Number</Label>
                                        <Input
                                            id="recipient"
                                            placeholder="+1234567890"
                                            value={messageData.recipient}
                                            onChange={(e) => setMessageData({ ...messageData, recipient: e.target.value })}
                                        />
                                    </div>
                                    <div className="space-y-2">
                                        <Label htmlFor="template">Template (Optional)</Label>
                                        <Select
                                            value={messageData.template}
                                            onValueChange={(value) => setMessageData({ ...messageData, template: value })}
                                        >
                                            <SelectTrigger>
                                                <SelectValue placeholder="Select a template" />
                                            </SelectTrigger>
                                            <SelectContent>
                                                <SelectItem value="welcome">Welcome Message</SelectItem>
                                                <SelectItem value="promo">Promotional</SelectItem>
                                                <SelectItem value="notification">Notification</SelectItem>
                                            </SelectContent>
                                        </Select>
                                    </div>
                                    <div className="space-y-2">
                                        <Label htmlFor="message">Message</Label>
                                        <Textarea
                                            id="message"
                                            placeholder="Enter your message..."
                                            value={messageData.message}
                                            onChange={(e) => setMessageData({ ...messageData, message: e.target.value })}
                                            rows={4}
                                        />
                                        <p className="text-xs text-gray-500">
                                            {messageData.message.length}/160 characters ({Math.ceil(messageData.message.length / 160)} segment(s))
                                        </p>
                                    </div>
                                    <Button className="w-full" onClick={handleSendMessage}>
                                        Send Message
                                    </Button>
                                </div>
                            </DialogContent>
                        </Dialog>
                    </div>
                </div>

                {/* Statistics Cards */}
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

                {/* Credit Balance Card */}
                <Card className="p-4 bg-gradient-to-r from-purple-500 to-indigo-600 text-white">
                    <div className="flex items-center justify-between">
                        <div className="flex items-center gap-4">
                            <div className="p-3 bg-white/20 rounded-full">
                                <CreditCard className="w-8 h-8" />
                            </div>
                            <div>
                                <p className="text-purple-100">Available Credits</p>
                                <p className="text-3xl font-bold">1,250</p>
                            </div>
                        </div>
                        <div className="flex gap-3">
                            <Button variant="secondary" className="flex items-center gap-2">
                                <Users className="w-4 h-4" />
                                Buy Credits
                            </Button>
                        </div>
                    </div>
                </Card>

                {/* Charts Section */}
                <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <Card className="p-4">
                        <h3 className="text-lg font-semibold mb-4">Weekly Activity</h3>
                        <ResponsiveContainer width="100%" height={300}>
                            <BarChart data={dailyStats}>
                                <CartesianGrid strokeDasharray="3 3" />
                                <XAxis dataKey="date" />
                                <YAxis />
                                <Tooltip />
                                <Bar dataKey="sent" fill="#3b82f6" name="Sent" />
                                <Bar dataKey="delivered" fill="#22c55e" name="Delivered" />
                                <Bar dataKey="failed" fill="#ef4444" name="Failed" />
                            </BarChart>
                        </ResponsiveContainer>
                    </Card>

                    <Card className="p-4">
                        <h3 className="text-lg font-semibold mb-4">Monthly Trend</h3>
                        <ResponsiveContainer width="100%" height={300}>
                            <LineChart data={monthlyStats}>
                                <CartesianGrid strokeDasharray="3 3" />
                                <XAxis dataKey="month" />
                                <YAxis />
                                <Tooltip />
                                <Line type="monotone" dataKey="sent" stroke="#3b82f6" strokeWidth={2} name="Sent" />
                                <Line type="monotone" dataKey="delivered" stroke="#22c55e" strokeWidth={2} name="Delivered" />
                            </LineChart>
                        </ResponsiveContainer>
                    </Card>
                </div>

                {/* Recent Messages */}
                <Card className="p-4">
                    <div className="flex justify-between items-center mb-4">
                        <h3 className="text-lg font-semibold">Recent Messages</h3>
                        <Button variant="outline" size="sm">View All</Button>
                    </div>
                    <div className="overflow-x-auto">
                        <table className="w-full">
                            <thead>
                                <tr className="text-left text-sm text-gray-500 border-b">
                                    <th className="pb-3">Recipient</th>
                                    <th className="pb-3">Message</th>
                                    <th className="pb-3">Status</th>
                                    <th className="pb-3">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                {[
                                    { recipient: '+1234567890', message: 'Your verification code is 123456', status: 'delivered', date: '2 min ago' },
                                    { recipient: '+1987654321', message: 'Welcome to our service!', status: 'sent', date: '5 min ago' },
                                    { recipient: '+1122334455', message: 'Your appointment is confirmed', status: 'delivered', date: '10 min ago' },
                                    { recipient: '+1555666777', message: 'Your order has shipped', status: 'pending', date: '15 min ago' },
                                    { recipient: '+1888999000', message: 'Your password reset code...', status: 'failed', date: '20 min ago' },
                                ].map((msg, index) => (
                                    <tr key={index} className="border-b last:border-0">
                                        <td className="py-3">{msg.recipient}</td>
                                        <td className="py-3 truncate max-w-xs">{msg.message}</td>
                                        <td className="py-3">
                                            <span className={`inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                                ${msg.status === 'delivered' ? 'bg-green-100 text-green-800' : 
                                                  msg.status === 'sent' ? 'bg-blue-100 text-blue-800' :
                                                  msg.status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                                  'bg-red-100 text-red-800'}`}>
                                                {msg.status}
                                            </span>
                                        </td>
                                        <td className="py-3 text-sm text-gray-500">{msg.date}</td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </Card>

                {/* Quick Actions */}
                <div className="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <Button variant="outline" className="h-20 flex flex-col items-center justify-center gap-2">
                        <MessageSquare className="w-6 h-6" />
                        <span>Send Single SMS</span>
                    </Button>
                    <Button variant="outline" className="h-20 flex flex-col items-center justify-center gap-2">
                        <Users className="w-6 h-6" />
                        <span>Bulk Messaging</span>
                    </Button>
                    <Button variant="outline" className="h-20 flex flex-col items-center justify-center gap-2">
                        <Send className="w-6 h-6" />
                        <span>Campaigns</span>
                    </Button>
                    <Button variant="outline" className="h-20 flex flex-col items-center justify-center gap-2">
                        <CreditCard className="w-6 h-6" />
                        <span>Buy Credits</span>
                    </Button>
                </div>
            </div>
        </AppLayout>
    );
}
