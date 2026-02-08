import { Head } from '@inertiajs/react';
import { useState } from 'react';
import AppLayout from '@/layouts/app-layout';
import { Card } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Input } from '@/components/ui/input';
import { Textarea } from '@/components/ui/textarea';
import {
    Plus,
    Search,
    FileText,
    Edit,
    Trash2,
    Copy,
    Eye,
    Users,
} from 'lucide-react';

const breadcrumbs = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Templates', href: '/sms/templates' },
];

export default function SmsTemplates() {
    const [searchTerm, setSearchTerm] = useState('');

    const templates = [
        { id: 1, name: 'Welcome Message', content: 'Welcome {name} to our service! Your account has been created successfully.', variables: ['name'], uses: 1250, active: true },
        { id: 2, name: 'OTP Verification', content: 'Your verification code is {code}. This code expires in 10 minutes.', variables: ['code'], uses: 3420, active: true },
        { id: 3, name: 'Order Confirmation', content: 'Thank you for your order! Order #{order_id} has been confirmed.', variables: ['order_id'], uses: 890, active: true },
        { id: 4, name: 'Shipping Update', content: 'Your order {order_id} has been shipped via {courier}. Track at: {tracking_url}', variables: ['order_id', 'courier', 'tracking_url'], uses: 456, active: false },
        { id: 5, name: 'Promo Code', content: 'Use code {code} for {discount}% off! Valid until {date}.', variables: ['code', 'discount', 'date'], uses: 234, active: true },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Templates" />
            
            <div className="p-6 space-y-6">
                {/* Header */}
                <div className="flex justify-between items-center">
                    <div>
                        <h1 className="text-2xl font-bold">Templates</h1>
                        <p className="text-gray-500">Create and manage message templates</p>
                    </div>
                    <Button>
                        <Plus className="w-4 h-4 mr-2" />
                        New Template
                    </Button>
                </div>

                {/* Search */}
                <Card className="p-4">
                    <div className="relative w-64">
                        <Search className="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" />
                        <Input
                            placeholder="Search templates..."
                            value={searchTerm}
                            onChange={(e) => setSearchTerm(e.target.value)}
                            className="pl-10"
                        />
                    </div>
                </Card>

                {/* Templates Grid */}
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    {templates.map((template) => (
                        <Card key={template.id} className="p-4 hover:shadow-lg transition-shadow">
                            <div className="flex justify-between items-start mb-3">
                                <div className="flex items-center gap-2">
                                    <FileText className="w-5 h-5 text-blue-500" />
                                    <h3 className="font-semibold">{template.name}</h3>
                                </div>
                                <div className="flex gap-1">
                                    <Button variant="ghost" size="sm">
                                        <Eye className="w-4 h-4" />
                                    </Button>
                                    <Button variant="ghost" size="sm">
                                        <Edit className="w-4 h-4" />
                                    </Button>
                                    <Button variant="ghost" size="sm">
                                        <Copy className="w-4 h-4" />
                                    </Button>
                                </div>
                            </div>
                            
                            <p className="text-sm text-gray-600 mb-3 line-clamp-2">
                                {template.content}
                            </p>
                            
                            <div className="flex flex-wrap gap-1 mb-3">
                                {template.variables.map((var, idx) => (
                                    <Badge key={idx} variant="secondary" className="text-xs">
                                        {var}
                                    </Badge>
                                ))}
                            </div>
                            
                            <div className="flex justify-between items-center text-sm text-gray-500">
                                <span>{template.uses.toLocaleString()} uses</span>
                                <Badge variant={template.active ? 'default' : 'secondary'}>
                                    {template.active ? 'Active' : 'Inactive'}
                                </Badge>
                            </div>
                        </Card>
                    ))}
                </div>
            </div>
        </AppLayout>
    );
}
