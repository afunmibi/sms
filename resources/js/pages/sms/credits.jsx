import { Head } from '@inertiajs/react';
import { useState } from 'react';
import AppLayout from '@/layouts/app-layout';
import { Card } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import {
    CreditCard,
    TrendingUp,
    TrendingDown,
    DollarSign,
    ArrowUpRight,
    ArrowDownRight,
    History,
    Plus,
} from 'lucide-react';

const breadcrumbs = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Credits', href: '/sms/credits' },
];

export default function SmsCredits() {
    const [selectedPackage, setSelectedPackage] = useState(null);

    const packages = [
        { id: 1, credits: 100, price: 1.00, perCredit: 0.01, popular: false },
        { id: 2, credits: 500, price: 4.50, perCredit: 0.009, popular: true },
        { id: 3, credits: 1000, price: 8.00, perCredit: 0.008, popular: false },
        { id: 4, credits: 5000, price: 35.00, perCredit: 0.007, popular: false },
    ];

    const transactions = [
        { id: 1, type: 'purchase', credits: 500, amount: 4.50, date: '2024-01-15', description: 'Credit purchase' },
        { id: 2, type: 'usage', credits: -50, amount: 0.50, date: '2024-01-14', description: 'Campaign: New Year Promo' },
        { id: 3, type: 'usage', credits: -25, amount: 0.25, date: '2024-01-13', description: 'Bulk SMS: Welcome series' },
        { id: 4, type: 'bonus', credits: 100, amount: 0, date: '2024-01-10', description: 'Referral bonus' },
        { id: 5, type: 'purchase', credits: 1000, amount: 8.00, date: '2024-01-05', description: 'Credit purchase' },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Credits" />
            
            <div className="p-6 space-y-6">
                {/* Header */}
                <div className="flex justify-between items-center">
                    <div>
                        <h1 className="text-2xl font-bold">SMS Credits</h1>
                        <p className="text-gray-500">Manage your SMS credits and purchase history</p>
                    </div>
                </div>

                {/* Credit Balance */}
                <Card className="p-6 bg-gradient-to-r from-purple-500 to-indigo-600 text-white">
                    <div className="flex items-center justify-between">
                        <div className="flex items-center gap-4">
                            <div className="p-4 bg-white/20 rounded-full">
                                <CreditCard className="w-10 h-10" />
                            </div>
                            <div>
                                <p className="text-purple-100">Available Credits</p>
                                <p className="text-4xl font-bold">1,250</p>
                            </div>
                        </div>
                        <Button variant="secondary" className="flex items-center gap-2">
                            <Plus className="w-4 h-4" />
                            Buy Credits
                        </Button>
                    </div>
                    
                    <div className="grid grid-cols-3 gap-6 mt-6 pt-6 border-t border-white/20">
                        <div>
                            <p className="text-purple-200 text-sm">This Month Usage</p>
                            <p className="text-xl font-semibold">2,450 credits</p>
                        </div>
                        <div>
                            <p className="text-purple-200 text-sm">Avg. Daily Usage</p>
                            <p className="text-xl font-semibold">82 credits</p>
                        </div>
                        <div>
                            <p className="text-purple-200 text-sm">Estimated Days Left</p>
                            <p className="text-xl font-semibold">15 days</p>
                        </div>
                    </div>
                </Card>

                {/* Purchase Packages */}
                <div>
                    <h2 className="text-lg font-semibold mb-4">Purchase Credits</h2>
                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        {packages.map((pkg) => (
                            <Card 
                                key={pkg.id} 
                                className={`p-4 cursor-pointer transition-all ${
                                    selectedPackage === pkg.id ? 'ring-2 ring-purple-500' : ''
                                } ${pkg.popular ? 'bg-purple-50' : ''}`}
                                onClick={() => setSelectedPackage(pkg.id)}
                            >
                                {pkg.popular && (
                                    <Badge className="mb-2">Most Popular</Badge>
                                )}
                                <div className="text-center">
                                    <p className="text-3xl font-bold">{pkg.credits.toLocaleString()}</p>
                                    <p className="text-gray-500">credits</p>
                                    <div className="mt-4">
                                        <p className="text-2xl font-bold">${pkg.price.toFixed(2)}</p>
                                        <p className="text-xs text-gray-500">{pkg.perCredit.toFixed(4)} per credit</p>
                                    </div>
                                    <Button className="w-full mt-4" variant={pkg.popular ? 'default' : 'outline'}>
                                        Select
                                    </Button>
                                </div>
                            </Card>
                        ))}
                    </div>
                </div>

                {/* Transaction History */}
                <Card className="p-4">
                    <div className="flex justify-between items-center mb-4">
                        <h3 className="font-semibold">Recent Transactions</h3>
                        <Button variant="outline" size="sm">
                            <History className="w-4 h-4 mr-2" />
                            View All
                        </Button>
                    </div>
                    
                    <div className="space-y-3">
                        {transactions.map((tx) => (
                            <div key={tx.id} className="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div className="flex items-center gap-3">
                                    <div className={`p-2 rounded-full ${
                                        tx.type === 'purchase' ? 'bg-green-100' :
                                        tx.type === 'usage' ? 'bg-red-100' :
                                        tx.type === 'bonus' ? 'bg-blue-100' :
                                        'bg-gray-100'
                                    }`}>
                                        {tx.type === 'purchase' ? (
                                            <DollarSign className="w-4 h-4 text-green-600" />
                                        ) : tx.type === 'usage' ? (
                                            <ArrowDownRight className="w-4 h-4 text-red-600" />
                                        ) : tx.type === 'bonus' ? (
                                            <ArrowUpRight className="w-4 h-4 text-blue-600" />
                                        ) : (
                                            <TrendingUp className="w-4 h-4 text-gray-600" />
                                        )}
                                    </div>
                                    <div>
                                        <p className="font-medium">{tx.description}</p>
                                        <p className="text-sm text-gray-500">{tx.date}</p>
                                    </div>
                                </div>
                                <div className="text-right">
                                    <p className={`font-semibold ${
                                        tx.credits > 0 ? 'text-green-600' : 'text-red-600'
                                    }`}>
                                        {tx.credits > 0 ? '+' : ''}{tx.credits.toLocaleString()}
                                    </p>
                                    <p className="text-sm text-gray-500">
                                        ${Math.abs(tx.amount).toFixed(2)}
                                    </p>
                                </div>
                            </div>
                        ))}
                    </div>
                </Card>
            </div>
        </AppLayout>
    );
}
