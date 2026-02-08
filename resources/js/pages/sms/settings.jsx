import { Head } from '@inertiajs/react';
import { useState } from 'react';
import AppLayout from '@/layouts/app-layout';
import { Card } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Badge } from '@/components/ui/badge';
import {
    Settings,
    Key,
    Bell,
    Shield,
    Globe,
    Save,
    RefreshCw,
    Eye,
    EyeOff,
} from 'lucide-react';

const breadcrumbs = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Settings', href: '/sms/settings' },
];

export default function SmsSettings() {
    const [showApiSecret, setShowApiSecret] = useState(false);
    const [gatewaySettings, setGatewaySettings] = useState({
        twilio: { sid: 'AC...', token: '••••••••••••••••', from: '+1234567890', active: true },
        vonage: { key: '••••••••', secret: '••••••••', from: 'SMS', active: false },
        aws: { key: '••••••••', secret: '••••••••', region: 'us-east-1', from: 'SMS', active: false },
    });

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Settings" />
            
            <div className="p-6 space-y-6">
                {/* Header */}
                <div>
                    <h1 className="text-2xl font-bold">SMS Settings</h1>
                    <p className="text-gray-500">Configure your SMS gateway and preferences</p>
                </div>

                <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    {/* Sidebar Navigation */}
                    <div className="space-y-2">
                        <Card className="p-2">
                            <Button variant="ghost" className="w-full justify-start">
                                <Key className="w-4 h-4 mr-2" />
                                API Keys
                            </Button>
                        </Card>
                        <Card className="p-2">
                            <Button variant="ghost" className="w-full justify-start">
                                <Settings className="w-4 h-4 mr-2" />
                                Gateway Settings
                            </Button>
                        </Card>
                        <Card className="p-2">
                            <Button variant="ghost" className="w-full justify-start">
                                <Bell className="w-4 h-4 mr-2" />
                                Notifications
                            </Button>
                        </Card>
                        <Card className="p-2">
                            <Button variant="ghost" className="w-full justify-start">
                                <Shield className="w-4 h-4 mr-2" />
                                Security
                            </Button>
                        </Card>
                    </div>

                    {/* Main Content */}
                    <div className="lg:col-span-2 space-y-6">
                        {/* API Keys */}
                        <Card className="p-6">
                            <h2 className="text-lg font-semibold mb-4">API Keys</h2>
                            <div className="space-y-4">
                                <div className="p-4 bg-gray-50 rounded-lg">
                                    <div className="flex justify-between items-center mb-2">
                                        <Label>API Key</Label>
                                        <Badge variant="secondary">Active</Badge>
                                    </div>
                                    <div className="flex gap-2">
                                        <Input 
                                            value="sms_a1b2c3d4e5f6g7h8i9j0" 
                                            readOnly 
                                            className="font-mono"
                                        />
                                        <Button variant="outline" size="sm">Copy</Button>
                                    </div>
                                </div>
                                
                                <div className="p-4 bg-gray-50 rounded-lg">
                                    <div className="flex justify-between items-center mb-2">
                                        <Label>API Secret</Label>
                                        <Button 
                                            variant="ghost" 
                                            size="sm"
                                            onClick={() => setShowApiSecret(!showApiSecret)}
                                        >
                                            {showApiSecret ? (
                                                <><EyeOff className="w-4 h-4 mr-1" /> Hide</>
                                            ) : (
                                                <><Eye className="w-4 h-4 mr-1" /> Show</>
                                            )}
                                        </Button>
                                    </div>
                                    <div className="flex gap-2">
                                        <Input 
                                            value={showApiSecret ? 'a1b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6' : '••••••••••••••••••••••••••••••'} 
                                            readOnly 
                                            type={showApiSecret ? 'text' : 'password'}
                                            className="font-mono"
                                        />
                                        <Button variant="outline" size="sm">Copy</Button>
                                    </div>
                                </div>
                                
                                <Button variant="outline">
                                    <RefreshCw className="w-4 h-4 mr-2" />
                                    Regenerate Keys
                                </Button>
                            </div>
                        </Card>

                        {/* Gateway Settings */}
                        <Card className="p-6">
                            <h2 className="text-lg font-semibold mb-4">Gateway Configuration</h2>
                            <div className="space-y-4">
                                {/* Twilio */}
                                <div className="p-4 border rounded-lg">
                                    <div className="flex justify-between items-center mb-4">
                                        <div className="flex items-center gap-2">
                                            <Globe className="w-5 h-5" />
                                            <h3 className="font-medium">Twilio</h3>
                                        </div>
                                        <Badge variant={gatewaySettings.twilio.active ? 'default' : 'secondary'}>
                                            {gatewaySettings.twilio.active ? 'Active' : 'Inactive'}
                                        </Badge>
                                    </div>
                                    <div className="grid grid-cols-2 gap-4">
                                        <div className="space-y-2">
                                            <Label>Account SID</Label>
                                            <Input defaultValue={gatewaySettings.twilio.sid} />
                                        </div>
                                        <div className="space-y-2">
                                            <Label>Auth Token</Label>
                                            <Input type="password" defaultValue={gatewaySettings.twilio.token} />
                                        </div>
                                        <div className="space-y-2">
                                            <Label>From Number</Label>
                                            <Input defaultValue={gatewaySettings.twilio.from} />
                                        </div>
                                    </div>
                                </div>

                                {/* Vonage */}
                                <div className="p-4 border rounded-lg">
                                    <div className="flex justify-between items-center mb-4">
                                        <div className="flex items-center gap-2">
                                            <Globe className="w-5 h-5" />
                                            <h3 className="font-medium">Vonage</h3>
                                        </div>
                                        <Badge variant={gatewaySettings.vonage.active ? 'default' : 'secondary'}>
                                            {gatewaySettings.vonage.active ? 'Active' : 'Inactive'}
                                        </Badge>
                                    </div>
                                    <div className="grid grid-cols-2 gap-4">
                                        <div className="space-y-2">
                                            <Label>API Key</Label>
                                            <Input defaultValue={gatewaySettings.vonage.key} />
                                        </div>
                                        <div className="space-y-2">
                                            <Label>API Secret</Label>
                                            <Input type="password" defaultValue={gatewaySettings.vonage.secret} />
                                        </div>
                                        <div className="space-y-2">
                                            <Label>From Number</Label>
                                            <Input defaultValue={gatewaySettings.vonage.from} />
                                        </div>
                                    </div>
                                </div>
                                
                                <div className="flex justify-end">
                                    <Button>
                                        <Save className="w-4 h-4 mr-2" />
                                        Save Settings
                                    </Button>
                                </div>
                            </div>
                        </Card>

                        {/* Notifications */}
                        <Card className="p-6">
                            <h2 className="text-lg font-semibold mb-4">Notifications</h2>
                            <div className="space-y-4">
                                <div className="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div>
                                        <p className="font-medium">Low Balance Alert</p>
                                        <p className="text-sm text-gray-500">Notify when credits fall below threshold</p>
                                    </div>
                                    <Button variant="outline" size="sm">Configure</Button>
                                </div>
                                <div className="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div>
                                        <p className="font-medium">Delivery Reports</p>
                                        <p className="text-sm text-gray-500">Receive daily delivery statistics</p>
                                    </div>
                                    <Button variant="outline" size="sm">Configure</Button>
                                </div>
                                <div className="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div>
                                        <p className="font-medium">Campaign Completion</p>
                                        <p className="text-sm text-gray-500">Notify when campaigns complete</p>
                                    </div>
                                    <Button variant="outline" size="sm">Configure</Button>
                                </div>
                            </div>
                        </Card>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
