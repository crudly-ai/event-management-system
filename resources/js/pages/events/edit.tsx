import { Button } from '@/components/ui/form/button';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/form/select';
import { Input } from '@/components/ui/form/input';
import { DatePicker } from '@/components/ui/form/date-picker';
import { TimePicker } from '@/components/ui/form/time-picker';
import { Switch } from '@/components/ui/form/switch';
import { Textarea } from '@/components/ui/form/textarea';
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
import { EventEditModalProps } from './types';

export function EventEditModal({ open, onOpenChange, event, ...props }: EventEditModalProps) {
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
        category_id: null as number | null,
        title: '',
        date: '',
        time: '',
        location: '',
        capacity: '',
        status: 'active' as 'active' | 'inactive',
        description: '',

    });

    useEffect(() => {
        if (event && open) {
            setData({
                category_id: event.category_id,
                title: event.title,
                date: event.date,
                time: event.time,
                location: event.location,
                capacity: event.capacity,
                status: event.status,
                description: event.description || '',

            });

        } else if (!open) {
            reset();
        }
    }, [event, open]);



    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        if (event) {
            put(`/events/${event.id}`, {
                onSuccess: () => {
                    toast.success(t('Event updated successfully'));
                    reset();
                    onOpenChange(false);
                    window.dispatchEvent(new CustomEvent('refreshDataTable'));
                },
                onError: () => {
                    toast.error(t('Failed to update event'), { description: t('Please check the form and try again') });
                },
            });
        }
    };

    const handleClose = () => {
        reset();
        onOpenChange(false);
    };

    if (!event) return null;

    return (
        <Modal open={open} onOpenChange={handleClose}>
            <ModalContent className="sm:max-w-[800px] max-h-[90vh] overflow-y-auto">
                <form onSubmit={handleSubmit}>
                    <ModalHeader>
                        <ModalTitle>{t('Edit Event')}</ModalTitle>
                    </ModalHeader>
                    
                    <div className="space-y-6 py-4">
                        <div className="space-y-2">
                            <Label htmlFor="category_id">{t('Category Id')}</Label>
                            <Select value={data.category_id?.toString()} onValueChange={(value) => setData('category_id', parseInt(value))}>
                                <SelectTrigger>
                                    <SelectValue placeholder={t('Select Category')} />
                                </SelectTrigger>
                                <SelectContent>
                                    {relationshipData.eventCategories?.map((eventCategory) => (
                                        <SelectItem key={eventCategory.id} value={eventCategory.id.toString()}>
                                            {eventCategory.name || eventCategory.title}
                                        </SelectItem>
                                    ))}
                                </SelectContent>
                            </Select>
                        </div>

                        <div className="space-y-2">
                            <Label htmlFor="title">{t('Title')} *</Label>
                            <Input
                                id="title"
                                value={data.title}
                                onChange={(e) => setData('title', e.target.value)}
                                error={errors.title}
                            />
                            {errors.title && <p className="text-red-500 text-sm mt-1">{errors.title}</p>}
                        </div>

                        <div className="space-y-2">
                            <Label htmlFor="date">{t('Date')}</Label>
                            <DatePicker
                                value={data.date}
                                onChange={(value) => setData('date', value)}
                                placeholder={t('Select Date')}
                            />
                        </div>

                        <div className="space-y-2">
                            <Label htmlFor="time">{t('Time')}</Label>
                            <TimePicker
                                value={data.time}
                                onChange={(value) => setData('time', value)}
                                placeholder={t('Select Time')}
                            />
                        </div>

                        <div className="space-y-2">
                            <Label htmlFor="location">{t('Location')} *</Label>
                            <Input
                                id="location"
                                value={data.location}
                                onChange={(e) => setData('location', e.target.value)}
                                error={errors.location}
                            />
                            {errors.location && <p className="text-red-500 text-sm mt-1">{errors.location}</p>}
                        </div>

                        <div className="space-y-2">
                            <Label htmlFor="capacity">{t('Capacity')} *</Label>
                            <Input
                                id="capacity"
                                value={data.capacity}
                                onChange={(e) => setData('capacity', e.target.value)}
                                error={errors.capacity}
                            />
                            {errors.capacity && <p className="text-red-500 text-sm mt-1">{errors.capacity}</p>}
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

                        <div className="space-y-2">
                            <Label htmlFor="description">{t('Description')}</Label>
                            <Textarea
                                id="description"
                                value={data.description}
                                onChange={(e) => setData('description', e.target.value)}
                                rows={4}
                            />
                        </div>


                    </div>

                    <ModalFooter>
                        <Button type="button" variant="outline" onClick={handleClose}>
                            {t('Cancel')}
                        </Button>
                        <Button type="submit" disabled={processing}>
                            {t('Update Event')}
                        </Button>
                    </ModalFooter>
                </form>
            </ModalContent>
            <Toaster />
        </Modal>
    );
}