import { Button } from '@/components/ui/form/button';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/form/select';
import { Input } from '@/components/ui/form/input';
import { CurrencyInput } from '@/components/ui/form/currency-input';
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
import { TicketEditModalProps } from './types';

export function TicketEditModal({ open, onOpenChange, ticket, ...props }: TicketEditModalProps) {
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
        event_id: null as number | null,
        type: '',
        price: '0.00',

    });

    useEffect(() => {
        if (ticket && open) {
            setData({
                event_id: ticket.event_id,
                type: ticket.type,
                price: ticket.price,

            });

        } else if (!open) {
            reset();
        }
    }, [ticket, open]);



    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        if (ticket) {
            put(`/tickets/${ticket.id}`, {
                onSuccess: () => {
                    toast.success(t('Ticket updated successfully'));
                    reset();
                    onOpenChange(false);
                    window.dispatchEvent(new CustomEvent('refreshDataTable'));
                },
                onError: () => {
                    toast.error(t('Failed to update ticket'), { description: t('Please check the form and try again') });
                },
            });
        }
    };

    const handleClose = () => {
        reset();
        onOpenChange(false);
    };

    if (!ticket) return null;

    return (
        <Modal open={open} onOpenChange={handleClose}>
            <ModalContent className="sm:max-w-[800px] max-h-[90vh] overflow-y-auto">
                <form onSubmit={handleSubmit}>
                    <ModalHeader>
                        <ModalTitle>{t('Edit Ticket')}</ModalTitle>
                    </ModalHeader>
                    
                    <div className="space-y-6 py-4">
                        <div className="space-y-2">
                            <Label htmlFor="event_id">{t('Event Id')}</Label>
                            <Select value={data.event_id?.toString()} onValueChange={(value) => setData('event_id', parseInt(value))}>
                                <SelectTrigger>
                                    <SelectValue placeholder={t('Select Event')} />
                                </SelectTrigger>
                                <SelectContent>
                                    {relationshipData.events?.map((event) => (
                                        <SelectItem key={event.id} value={event.id.toString()}>
                                            {event.name || event.title}
                                        </SelectItem>
                                    ))}
                                </SelectContent>
                            </Select>
                        </div>

                        <div className="space-y-2">
                            <Label htmlFor="type">{t('Type')} *</Label>
                            <Input
                                id="type"
                                value={data.type}
                                onChange={(e) => setData('type', e.target.value)}
                                error={errors.type}
                            />
                            {errors.type && <p className="text-red-500 text-sm mt-1">{errors.type}</p>}
                        </div>

                        <div className="space-y-2">
                            <Label htmlFor="price">{t('Price')} *</Label>
                            <CurrencyInput
                                value={data.price}
                                onChange={(value) => setData('price', value)}
                                placeholder={t('Enter Price')}
                                currencySymbol={window.currencySettings?.currency_symbol || '$'}
                                currencyPosition={window.currencySettings?.currency_position || 'before'}
                                decimalSeparator={window.currencySettings?.decimal_separator || '.'}
                                thousandSeparator={window.currencySettings?.thousand_separator || ','}
                            />
                            {errors.price && <p className="text-red-500 text-sm mt-1">{errors.price}</p>}
                        </div>


                    </div>

                    <ModalFooter>
                        <Button type="button" variant="outline" onClick={handleClose}>
                            {t('Cancel')}
                        </Button>
                        <Button type="submit" disabled={processing}>
                            {t('Update Ticket')}
                        </Button>
                    </ModalFooter>
                </form>
            </ModalContent>
            <Toaster />
        </Modal>
    );
}