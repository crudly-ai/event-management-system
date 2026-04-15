import { Button } from '@/components/ui/form/button';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/form/select';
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
import { RegistrationEditModalProps } from './types';

export function RegistrationEditModal({ open, onOpenChange, registration, ...props }: RegistrationEditModalProps) {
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
        attendee_id: null as number | null,
        ticket_id: null as number | null,
        status: 'active' as 'active' | 'inactive',

    });

    useEffect(() => {
        if (registration && open) {
            setData({
                event_id: registration.event_id,
                attendee_id: registration.attendee_id,
                ticket_id: registration.ticket_id,
                status: registration.status,

            });

        } else if (!open) {
            reset();
        }
    }, [registration, open]);



    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        if (registration) {
            put(`/registrations/${registration.id}`, {
                onSuccess: () => {
                    toast.success(t('Registration updated successfully'));
                    reset();
                    onOpenChange(false);
                    window.dispatchEvent(new CustomEvent('refreshDataTable'));
                },
                onError: () => {
                    toast.error(t('Failed to update registration'), { description: t('Please check the form and try again') });
                },
            });
        }
    };

    const handleClose = () => {
        reset();
        onOpenChange(false);
    };

    if (!registration) return null;

    return (
        <Modal open={open} onOpenChange={handleClose}>
            <ModalContent className="sm:max-w-[800px] max-h-[90vh] overflow-y-auto">
                <form onSubmit={handleSubmit}>
                    <ModalHeader>
                        <ModalTitle>{t('Edit Registration')}</ModalTitle>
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
                            <Label htmlFor="attendee_id">{t('Attendee Id')}</Label>
                            <Select value={data.attendee_id?.toString()} onValueChange={(value) => setData('attendee_id', parseInt(value))}>
                                <SelectTrigger>
                                    <SelectValue placeholder={t('Select Attendee')} />
                                </SelectTrigger>
                                <SelectContent>
                                    {relationshipData.attendees?.map((attendee) => (
                                        <SelectItem key={attendee.id} value={attendee.id.toString()}>
                                            {attendee.name || attendee.title}
                                        </SelectItem>
                                    ))}
                                </SelectContent>
                            </Select>
                        </div>

                        <div className="space-y-2">
                            <Label htmlFor="ticket_id">{t('Ticket Id')}</Label>
                            <Select value={data.ticket_id?.toString()} onValueChange={(value) => setData('ticket_id', parseInt(value))}>
                                <SelectTrigger>
                                    <SelectValue placeholder={t('Select Ticket')} />
                                </SelectTrigger>
                                <SelectContent>
                                    {relationshipData.tickets?.map((ticket) => (
                                        <SelectItem key={ticket.id} value={ticket.id.toString()}>
                                            {ticket.name || ticket.title}
                                        </SelectItem>
                                    ))}
                                </SelectContent>
                            </Select>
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
                            {t('Update Registration')}
                        </Button>
                    </ModalFooter>
                </form>
            </ModalContent>
            <Toaster />
        </Modal>
    );
}