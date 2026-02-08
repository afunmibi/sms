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
    Plus,
    History,
} from 'lucide-react';

const breadcrumbs = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Send SMS', href: '/sms/send' },
];

export default function SmsSend() {
    const [messageData, setMessageData] = useState({
        recipient: '',
        message: '',
        template: '',
        sender_id: '',
    });

    const handleSendMessage = () => {
        console.log('Sending message:', messageData);
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Send SMS" />
            
            <div className="p-6 space-y-6">
                {/* Header */}
                <div className="flex justify-between items-center">
                    <div>
                        <h1 className="text-2xl font-bold">Send SMS</h1>
                        <p className="text-gray-500">Send individual or bulk SMS messages</p>
                    </div>
                </div>

                <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    {/* Send Form */}
                    <div className="lg:col-span-2">
                        <Card className="p-6">
                            <h2 className="text-lg font-semibold mb-4">Compose Message</h2>
                            <div className="space-y-4">
                                <div className="space-y-2">
                                    <Label htmlFor="recipient">Recipient Phone Number</Label>
                                    <Input
                                        id="recipient"
                                        placeholder="+1234567890 (comma separated for bulk)"
                                        value={messageData.recipient}
                                        onChange={(e) => setMessageData({ ...messageData, recipient: e.target.value })}
                                    />
                                    <p className="text-xs text-gray-500">Separate multiple numbers with commas</p>
                                </div>
                                
                                <div className="space-y-2">
                                    <Label htmlFor="sender_id">Sender ID (Optional)</Label>
                                    <Select
                                        value={messageData.sender_id}
                                        onValueChange={(value) => setMessageData({ ...messageData, sender_id: value })}
                                    >
                                        <SelectTrigger>
                                            <SelectValue placeholder="Default Sender" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem value="default">Default Sender</SelectItem>
                                            <SelectItem value="ALERT">ALERT</SelectItem>
                                            <SelectItem value="NOTIFY">NOTIFY</SelectItem>
                                        </SelectContent>
                                    </Select>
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
                                            <SelectItem value="otp">OTP Verification</SelectItem>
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
                                        rows={6}
                                    />
                                    <div className="flex justify-between text-xs text-gray-500">
                                        <span>{messageData.message.length} characters</span>
                                        <span>{Math.ceil(messageData.message.length / 160)} segment(s)</span>
                                    </div>
                                </div>
                                
                                <div className="flex gap-3">
                                    <Button className="flex-1" onClick={handleSendMessage}>
                                        <Send className="w-4 h-4 mr-2" />
                                        Send SMS
                                    </Button>
                                    <Button variant="outline">
                                        <Calendar className="w-4 h-4 mr-2" />
                                        Schedule
                                    </Button>
                                </div>
                            </div>
                        </Card>
                    </div>

                    {/* Quick Info */}
                    <div className="space-y-4">
                        <Card className="p-4">
                            <h3 className="font-semibold mb-3">Quick Stats</h3>
                            <div className="space-y-3">
                                <div className="flex justify-between">
                                    <span className="text-sm text-gray-500">Available Credits</span>
                                    <span className="font-semibold">1,250</span>
                                </div>
                                <div className="flex justify-between">
                                    <span className="text-sm text-gray-500">Cost per SMS</span>
                                    <span className="font-semibold">$0.01</span>
                                </div>
                                <div className="flex justify-between">
                                    <span className="text-sm text-gray-500">Last Sent</span>
                                    <span className="font-semibold">2 min ago</span>
                                </div>
                            </div>
                        </Card>

                        <Card className="p-4">
                            <h3 className="font-semibold mb-3">Quick Actions</h3>
                            <div className="space-y-2">
                                <Button variant="outline" className="w-full justify-start" size="sm">
                                    <Plus className="w-4 h-4 mr-2" />
                                    New Template
                                </Button>
                                <Button variant="outline" className="w-full justify-start" size="sm">
                                    <Users className="w-4 h-4 mr-2" />
                                    Import Contacts
                                </Button>
                                <Button variant="outline" className="w-full justify-start" size="sm">
                                    <History className="w-4 h-4 mr-2" />
                                    Recent Messages
                                </Button>
                            </div>
                        </Card>

                        <Card className="p-4">
                            <h3 className="font-semibold mb-3">Saved Templates</h3>
                            <div className="space-y-2">
                                <div className="p-2 bg-gray-50 rounded cursor-pointer hover:bg-gray-100">
                                    <p className="text-sm font-medium">Welcome Message</p>
                                    <p className="text-xs text-gray-500 truncate">Welcome {name}!</p>
                                </div>
                                <div className="p-2 bg-gray-50 rounded cursor-pointer hover:bg-gray-100">
                                    <p className="text-sm font-medium">OTP Verification</p>
                                    <p className="text-xs text-gray-500 truncate">Your OTP is {code}</p>
                                </div>
                                <div className="p-2 bg-gray-50 rounded cursor-pointer hover:bg-gray-100">
                                    <p className="text-sm font-medium">Order Update</p>
                                    <p className="text-xs text-gray-500 truncate">Your order {order_id}</p>
                                </div>
                            </div>
                        </Card>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
