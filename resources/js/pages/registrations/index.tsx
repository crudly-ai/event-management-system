import { YajraDataTable } from '@/components/datatable';
import AuthenticatedLayout from '@/layouts/authenticated-layout';
import { createBreadcrumbs } from '@/layouts/app/breadcrumbs';
import { Head, router } from '@inertiajs/react';
import { useFormatters } from '@/utils/formatters';
import { RegistrationCreateModal } from './create';
import { RegistrationEditModal } from './edit';
import { RegistrationViewModal } from './view';
import { RegistrationIndexProps } from './types';
import { usePermissions } from '@/hooks/use-permissions';
import { useTranslations } from '@/hooks/use-translations';
import { useToast } from '@/hooks/use-toast';
import { Button } from '@/components/ui/form/button';
import { Toaster } from '@/components/ui/feedback/toaster';
import { Card, CardContent } from '@/components/ui/layout/card';
import { Badge } from '@/components/ui/feedback/badge';
import { Plus, Eye, Edit, Trash2, Calendar, Clipboard } from 'lucide-react';
import React, { useState, useRef, useEffect } from 'react';
import { ConfirmationDialog } from '@/components/ui/confirmation-dialog';

export default function Index(props: RegistrationIndexProps) {
    const { hasPermission } = usePermissions();
    const { t } = useTranslations();
    const { toast } = useToast();
    const { formatDate } = useFormatters();
    
    // Set currency settings globally
    React.useEffect(() => {
        if (props.currencySettings) {
            window.currencySettings = props.currencySettings;
        }
    }, [props.currencySettings]);
    const [createModalOpen, setCreateModalOpen] = useState(false);
    const [editModalOpen, setEditModalOpen] = useState(false);
    const [viewModalOpen, setViewModalOpen] = useState(false);
    const [deleteDialogOpen, setDeleteDialogOpen] = useState(false);
    const [selectedRegistration, setSelectedRegistration] = useState<any>(null);
    const tableRef = useRef<any>(null);


        const eventsOptions = props.events?.map((event) => ({
            value: event.id.toString(),
            label: event.name || event.title || event.id.toString()
        })) || [];

        const attendeesOptions = props.attendees?.map((attendee) => ({
            value: attendee.id.toString(),
            label: attendee.name || attendee.title || attendee.id.toString()
        })) || [];

        const ticketsOptions = props.tickets?.map((ticket) => ({
            value: ticket.id.toString(),
            label: ticket.name || ticket.title || ticket.id.toString()
        })) || [];

        const statusOptions = [
            { value: 'active', label: t('Active') },
            { value: 'inactive', label: t('Inactive') },
        ];


    useEffect(() => {
        const handleRefresh = () => {
            if (tableRef.current) {
                tableRef.current.refresh();
            }
        };

        window.addEventListener('refreshDataTable', handleRefresh);
        return () => window.removeEventListener('refreshDataTable', handleRefresh);
    }, []);



    const columns = [
        {
            data: 'id',
            name: 'id',
            title: t('ID'),
            orderable: true,
            searchable: false,
        },
        {
            data: 'event_name',
            name: 'event_name',
            title: t('Event'),
            orderable: true,
            searchable: false,
            render: (data: any) => data || '-',
        },
        {
            data: 'attendee_name',
            name: 'attendee_name',
            title: t('Attendee'),
            orderable: true,
            searchable: false,
            render: (data: any) => data || '-',
        },
        {
            data: 'ticket_name',
            name: 'ticket_name',
            title: t('Ticket'),
            orderable: true,
            searchable: false,
            render: (data: any) => data || '-',
        },
        {
            data: 'status',
            name: 'status',
            title: t('Status'),
            orderable: true,
            searchable: true,
            render: (data: string) => (
                <Badge variant={data === 'active' ? 'default' : 'destructive'} className="text-xs capitalize">
                    {data}
                </Badge>
            ),
        },
        {
            data: 'created_at_formatted',
            name: 'created_at',
            title: t('Created At'),
            orderable: true,
            searchable: false,
            render: (data: string) => formatDate(data)
        },
    ];

    const filters = [
        {
            key: 'event_id_filter',
            label: t('Event'),
            type: 'select' as const,
            options: eventsOptions,
            placeholder: t('Filter by event')
        },
        {
            key: 'attendee_id_filter',
            label: t('Attendee'),
            type: 'select' as const,
            options: attendeesOptions,
            placeholder: t('Filter by attendee')
        },
        {
            key: 'ticket_id_filter',
            label: t('Ticket'),
            type: 'select' as const,
            options: ticketsOptions,
            placeholder: t('Filter by ticket')
        },
        {
            key: 'status_filter',
            label: t('Status'),
            type: 'select' as const,
            options: statusOptions,
            placeholder: t('Filter by status')
        },
        {
            key: 'date_from',
            label: 'Created From',
            type: 'date' as const,
            placeholder: 'Select start date'
        },
        {
            key: 'date_to',
            label: 'Created To',
            type: 'date' as const,
            placeholder: 'Select end date'
        }
    ];

    const customActions = (
        <>
            {hasPermission('create_registration') && (
                <Button onClick={() => setCreateModalOpen(true)}>
                    <Plus className="h-4 w-4 mr-2" />
                    {t('Create Registration')}
                </Button>
            )}
        </>
    );

    const customRowActions = (item: any) => (
        <>
            {hasPermission('view_registration') && (
                <Button
                    variant="ghost"
                    size="sm"
                    onClick={() => {
                        setSelectedRegistration(item);
                        setViewModalOpen(true);
                    }}
                >
                    <Eye className="h-4 w-4" />
                </Button>
            )}
            {hasPermission('edit_registration') && (
                <Button
                    variant="ghost"
                    size="sm"
                    onClick={() => {
                        setSelectedRegistration(item);
                        setEditModalOpen(true);
                    }}
                >
                    <Edit className="h-4 w-4" />
                </Button>
            )}
            {hasPermission('delete_registration') && (
                <Button
                    variant="ghost"
                    size="sm"
                    onClick={() => {
                        setSelectedRegistration(item);
                        setDeleteDialogOpen(true);
                    }}
                >
                    <Trash2 className="h-4 w-4" />
                </Button>
            )}
        </>
    );

    const renderGridItem = (registration: any) => (
        <Card className="bg-white border hover:shadow-md transition-shadow">
            <CardContent className="p-4">
                <div className="space-y-3">
                    <div className="flex items-start gap-3">
                        <div className="w-12 h-12 rounded-lg bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center border-2 border-blue-200 flex-shrink-0">
                            <Clipboard className="h-6 w-6 text-blue-600" />
                        </div>
                        <div className="flex-1 min-w-0">
                            <h3 className="font-semibold text-gray-900 truncate text-sm leading-tight">
                                {registration.event_id || `Registration #${registration.id}`}
                            </h3>
                            <p className="text-xs text-gray-500 truncate mt-0.5">
                                {registration.event?.name || registration.event?.title || '-'}
                            </p>
                        </div>
                        <div className="flex items-center gap-1 flex-shrink-0">
                            {customRowActions(registration)}
                        </div>
                    </div>
                    
                    <div className="space-y-2">
                        <div className="flex flex-wrap gap-1">
                            <Badge variant={registration.status === 'active' ? 'default' : 'secondary'} className="text-xs px-2 py-0.5 capitalize">
                                {registration.status}
                            </Badge>
                        </div>
                        <div className="grid grid-cols-2 gap-2 text-xs">
                            <div className="flex justify-between">
                                <span className="text-gray-600 truncate">Attendee Id:</span>
                                <span className="font-medium text-gray-900 truncate ml-1">
{registration.attendee?.name || registration.attendee?.title || '-'}                                </span>
                            </div>
                            <div className="flex justify-between">
                                <span className="text-gray-600 truncate">Ticket Id:</span>
                                <span className="font-medium text-gray-900 truncate ml-1">
{registration.ticket?.name || registration.ticket?.title || '-'}                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div className="flex items-center justify-between text-xs text-gray-500 pt-2 border-t">
                        <div className="flex items-center gap-1">
                            <Clipboard className="h-3 w-3" />
                            <span>{t('Registration')}</span>
                        </div>
                        <div className="flex items-center gap-1">
                            <Calendar className="h-3 w-3" />
                            <span>{formatDate(registration.created_at_formatted)}</span>
                        </div>
                    </div>
                </div>
            </CardContent>
        </Card>
    );

    const breadcrumbs = createBreadcrumbs('registrations');

    return (
        <AuthenticatedLayout breadcrumbs={breadcrumbs}>
            <Head title={t('Registrations')} />
            <div className="p-6">
                <YajraDataTable
                    ref={tableRef}
                    url="/registrations"
                    columns={columns}
                    title={t('Registrations')}
                    customActions={customActions}
                    customRowActions={customRowActions}
                    filters={filters}
                    gridViewEnabled={true}
                    renderGridItem={renderGridItem}
                    emptyStateIcon={<Clipboard className="h-8 w-8 text-gray-400" />}
                />
            
                {hasPermission('create_registration') && (
                    <RegistrationCreateModal
                        open={createModalOpen}
                        onOpenChange={setCreateModalOpen}
                        {...props}
                    />
                )}
                
                {hasPermission('edit_registration') && (
                    <RegistrationEditModal
                        open={editModalOpen}
                        onOpenChange={setEditModalOpen}
                        registration={selectedRegistration}
                        {...props}
                    />
                )}
                
                {hasPermission('view_registration') && (
                    <RegistrationViewModal
                        open={viewModalOpen}
                        onOpenChange={setViewModalOpen}
                        registration={selectedRegistration}
                        onEdit={hasPermission('edit_registration') ? (registration) => {
                            setSelectedRegistration(registration);
                            setViewModalOpen(false);
                            setEditModalOpen(true);
                        } : undefined}
                    />
                )}
                
                <ConfirmationDialog
                    open={deleteDialogOpen}
                    onOpenChange={setDeleteDialogOpen}
                    title={t('Delete Registration')}
                    description={`Are you sure you want to delete ${selectedRegistration?.name}? This action cannot be undone.`}
                    confirmText={t('Delete')}
                    variant="destructive"
                    onConfirm={() => {
                        router.delete(`/registrations/${selectedRegistration.id}`, {
                            onSuccess: () => {
                                toast.success(t('Registration deleted successfully'));
                                window.dispatchEvent(new CustomEvent('refreshDataTable'));
                                setDeleteDialogOpen(false);
                            },
                            onError: () => {
                                toast.error(t('Failed to delete registration'), { description: t('Please try again') });
                            },
                        });
                    }}
                />
                <Toaster />
            </div>
        </AuthenticatedLayout>
    );
}