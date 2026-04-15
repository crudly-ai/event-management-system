import { Button } from '@/components/ui/form/button';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/form/select';
import { CurrencyInput } from '@/components/ui/form/currency-input';
import { Input } from '@/components/ui/form/input';
import { Switch } from '@/components/ui/form/switch';
import { Label } from '@/components/ui/form/label';
import {
    Modal,
    ModalContent,
    ModalFooter,
    ModalHeader,
    ModalTitle,
} from '@/components/ui/overlay/modal';
import { useForm } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import { useTranslations } from '@/hooks/use-translations';
import { useToast } from '@/hooks/use-toast';
import { Toaster } from '@/components/ui/feedback/toaster';
import { PaymentEditModalProps } from './types';

export function PaymentEditModal({ open, onOpenChange, payment, ...props }: PaymentEditModalProps) {
    const { t } = useTranslations();
    const { toast } = useToast();

    
    // Extract relationship data from props
    const relationshipData = Object.keys(props).reduce((acc, key) => {
        if (Array.isArray(props[key]) && props[key].length > 0 && props[key][0]?.id) {
            acc[key] = props[key];
        }
        return acc;
    }, {} as any);
    const { data, setData, put, processing, errors, reset } = useForm({
        registration_id: null as number | null,
        amount: '0.00',
        payment_method: '',
        status: 'active' as 'active' | 'inactive',

    });

    useEffect(() => {
        if (payment && open) {
            setData({
                registration_id: payment.registration_id,
                amount: payment.amount,
                payment_method: payment.payment_method,
                status: payment.status,

            });

        } else if (!open) {
            reset();
        }
    }, [payment, open]);



    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        if (payment) {
            put(`/payments/${payment.id}`, {
                onSuccess: () => {
                    toast.success(t('Payment updated successfully'));
                    reset();
                    onOpenChange(false);
                    window.dispatchEvent(new CustomEvent('refreshDataTable'));
                },
                onError: () => {
                    toast.error(t('Failed to update payment'), { description: t('Please check the form and try again') });
                },
            });
        }
    };

    const handleClose = () => {
        reset();
        onOpenChange(false);
    };

    if (!payment) return null;

    return (
        <Modal open={open} onOpenChange={handleClose}>
            <ModalContent className="sm:max-w-[800px] max-h-[90vh] overflow-y-auto">
                <form onSubmit={handleSubmit}>
                    <ModalHeader>
                        <ModalTitle>{t('Edit Payment')}</ModalTitle>
                    </ModalHeader>
                    
                    <div className="space-y-6 py-4">
                        <div className="space-y-2">
                            <Label htmlFor="registration_id">{t('Registration Id')}</Label>
                            <Select value={data.registration_id?.toString()} onValueChange={(value) => setData('registration_id', parseInt(value))}>
                                <SelectTrigger>
                                    <SelectValue placeholder={t('Select Registration')} />
                                </SelectTrigger>
                                <SelectContent>
                                    {relationshipData.registrations?.map((registration) => (
                                        <SelectItem key={registration.id} value={registration.id.toString()}>
                                            {registration.name || registration.title}
                                        </SelectItem>
                                    ))}
                                </SelectContent>
                            </Select>
                        </div>

                        <div className="space-y-2">
                            <Label htmlFor="amount">{t('Amount')} *</Label>
                            <CurrencyInput
                                value={data.amount}
                                onChange={(value) => setData('amount', value)}
                                placeholder={t('Enter Amount')}
                                currencySymbol={window.currencySettings?.currency_symbol || '$'}
                                currencyPosition={window.currencySettings?.currency_position || 'before'}
                                decimalSeparator={window.currencySettings?.decimal_separator || '.'}
                                thousandSeparator={window.currencySettings?.thousand_separator || ','}
                            />
                            {errors.amount && <p className="text-red-500 text-sm mt-1">{errors.amount}</p>}
                        </div>

                        <div className="space-y-2">
                            <Label htmlFor="payment_method">{t('Payment Method')} *</Label>
                            <Input
                                id="payment_method"
                                value={data.payment_method}
                                onChange={(e) => setData('payment_method', e.target.value)}
                                error={errors.payment_method}
                            />
                            {errors.payment_method && <p className="text-red-500 text-sm mt-1">{errors.payment_method}</p>}
                        </div>

                        <div className="space-y-2">
                            <Label htmlFor="status">{t('Status')} *</Label>
                            <div className="flex items-center space-x-2">
                                <Switch
                                    id="status"
                                    checked={data.status === 'active'}
                                    onCheckedChange={(checked) => setData('status', checked ? 'active' : 'inactive')}
                                />
                                <Label htmlFor="status">{t('Active Status')}</Label>
                            </div>
                        </div>


                    </div>

                    <ModalFooter>
                        <Button type="button" variant="outline" onClick={handleClose}>
                            {t('Cancel')}
                        </Button>
                        <Button type="submit" disabled={processing}>
                            {t('Update Payment')}
                        </Button>
                    </ModalFooter>
                </form>
            </ModalContent>
            <Toaster />
        </Modal>
    );
}