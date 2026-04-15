import { YajraDataTable } from '@/components/datatable';
import AuthenticatedLayout from '@/layouts/authenticated-layout';
import { createBreadcrumbs } from '@/layouts/app/breadcrumbs';
import { Head, router } from '@inertiajs/react';
import { useFormatters } from '@/utils/formatters';
import { TicketCreateModal } from './create';
import { TicketEditModal } from './edit';
import { TicketViewModal } from './view';
import { TicketIndexProps } from './types';
import { usePermissions } from '@/hooks/use-permissions';
import { useTranslations } from '@/hooks/use-translations';
import { useToast } from '@/hooks/use-toast';
import { Button } from '@/components/ui/form/button';
import { Toaster } from '@/components/ui/feedback/toaster';
import { Card, CardContent } from '@/components/ui/layout/card';

import { Plus, Eye, Edit, Trash2, Calendar, CreditCard } from 'lucide-react';
import React, { useState, useRef, useEffect } from 'react';
import { ConfirmationDialog } from '@/components/ui/confirmation-dialog';

export default function Index(props: TicketIndexProps) {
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
    const [selectedTicket, setSelectedTicket] = useState<any>(null);
    const tableRef = useRef<any>(null);


        const eventsOptions = props.events?.map((event) => ({
            value: event.id.toString(),
            label: event.name || event.title || event.id.toString()
        })) || [];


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
            data: 'type',
            name: 'type',
            title: t('Type'),
            orderable: true,
            searchable: true,
        },
        {
            data: 'price',
            name: 'price',
            title: t('Price'),
            orderable: true,
            searchable: false,
            render: (data: any) => {
                const formatCurrency = (amount: any) => {
                    const num = parseFloat(amount) || 0;
                    const settings = window.currencySettings || {};
                    const symbol = settings.currency_symbol || '$';
                    const position = settings.currency_position || 'before';
                    const thousandSep = settings.thousand_separator || ',';
                    const decimalSep = settings.decimal_separator || '.';
                    const parts = num.toFixed(2).split('.');
                    parts[0] = parts[0].replace(/\\B(?=(\\d{3})+(?!\\d))/g, thousandSep);
                    const formatted = parts.join(decimalSep);
                    return position === 'before' ? `${symbol}${formatted}` : `${formatted}${symbol}`;
                };
                return <span className="font-mono">{formatCurrency(data)}</span>;
            },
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
            key: 'price_min',
            label: t('Price Min'),
            type: 'number' as const,
            placeholder: t('Min amount')
        },
        {
            key: 'price_max',
            label: t('Price Max'),
            type: 'number' as const,
            placeholder: t('Max amount')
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
            {hasPermission('create_ticket') && (
                <Button onClick={() => setCreateModalOpen(true)}>
                    <Plus className="h-4 w-4 mr-2" />
                    {t('Create Ticket')}
                </Button>
            )}
        </>
    );

    const customRowActions = (item: any) => (
        <>
            {hasPermission('view_ticket') && (
                <Button
                    variant="ghost"
                    size="sm"
                    onClick={() => {
                        setSelectedTicket(item);
                        setViewModalOpen(true);
                    }}
                >
                    <Eye className="h-4 w-4" />
                </Button>
            )}
            {hasPermission('edit_ticket') && (
                <Button
                    variant="ghost"
                    size="sm"
                    onClick={() => {
                        setSelectedTicket(item);
                        setEditModalOpen(true);
                    }}
                >
                    <Edit className="h-4 w-4" />
                </Button>
            )}
            {hasPermission('delete_ticket') && (
                <Button
                    variant="ghost"
                    size="sm"
                    onClick={() => {
                        setSelectedTicket(item);
                        setDeleteDialogOpen(true);
                    }}
                >
                    <Trash2 className="h-4 w-4" />
                </Button>
            )}
        </>
    );

    const renderGridItem = (ticket: any) => (
        <Card className="bg-white border hover:shadow-md transition-shadow">
            <CardContent className="p-4">
                <div className="space-y-3">
                    <div className="flex items-start gap-3">
                        <div className="w-12 h-12 rounded-lg bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center border-2 border-blue-200 flex-shrink-0">
                            <CreditCard className="h-6 w-6 text-blue-600" />
                        </div>
                        <div className="flex-1 min-w-0">
                            <h3 className="font-semibold text-gray-900 truncate text-sm leading-tight">
                                {ticket.type || `Ticket #${ticket.id}`}
                            </h3>
                            <p className="text-xs text-gray-500 truncate mt-0.5">
                                {ticket.event?.name || ticket.event?.title || '-'}
                            </p>
                        </div>
                        <div className="flex items-center gap-1 flex-shrink-0">
                            {customRowActions(ticket)}
                        </div>
                    </div>
                    
                    <div className="space-y-2">
                        <div className="grid grid-cols-2 gap-2 text-xs">
                            <div className="flex justify-between">
                                <span className="text-gray-600 truncate">Price:</span>
                                <span className="font-medium text-gray-900 truncate ml-1">
{ticket.price ? `$${ticket.price}` : '-'}                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div className="flex items-center justify-between text-xs text-gray-500 pt-2 border-t">
                        <div className="flex items-center gap-1">
                            <CreditCard className="h-3 w-3" />
                            <span>{t('Ticket')}</span>
                        </div>
                        <div className="flex items-center gap-1">
                            <Calendar className="h-3 w-3" />
                            <span>{formatDate(ticket.created_at_formatted)}</span>
                        </div>
                    </div>
                </div>
            </CardContent>
        </Card>
    );

    const breadcrumbs = createBreadcrumbs('tickets');

    return (
        <AuthenticatedLayout breadcrumbs={breadcrumbs}>
            <Head title={t('Tickets')} />
            <div className="p-6">
                <YajraDataTable
                    ref={tableRef}
                    url="/tickets"
                    columns={columns}
                    title={t('Tickets')}
                    customActions={customActions}
                    customRowActions={customRowActions}
                    filters={filters}
                    gridViewEnabled={true}
                    renderGridItem={renderGridItem}
                    emptyStateIcon={<CreditCard className="h-8 w-8 text-gray-400" />}
                />
            
                {hasPermission('create_ticket') && (
                    <TicketCreateModal
                        open={createModalOpen}
                        onOpenChange={setCreateModalOpen}
                        {...props}
                    />
                )}
                
                {hasPermission('edit_ticket') && (
                    <TicketEditModal
                        open={editModalOpen}
                        onOpenChange={setEditModalOpen}
                        ticket={selectedTicket}
                        {...props}
                    />
                )}
                
                {hasPermission('view_ticket') && (
                    <TicketViewModal
                        open={viewModalOpen}
                        onOpenChange={setViewModalOpen}
                        ticket={selectedTicket}
                        onEdit={hasPermission('edit_ticket') ? (ticket) => {
                            setSelectedTicket(ticket);
                            setViewModalOpen(false);
                            setEditModalOpen(true);
                        } : undefined}
                    />
                )}
                
                <ConfirmationDialog
                    open={deleteDialogOpen}
                    onOpenChange={setDeleteDialogOpen}
                    title={t('Delete Ticket')}
                    description={`Are you sure you want to delete ${selectedTicket?.name}? This action cannot be undone.`}
                    confirmText={t('Delete')}
                    variant="destructive"
                    onConfirm={() => {
                        router.delete(`/tickets/${selectedTicket.id}`, {
                            onSuccess: () => {
                                toast.success(t('Ticket deleted successfully'));
                                window.dispatchEvent(new CustomEvent('refreshDataTable'));
                                setDeleteDialogOpen(false);
                            },
                            onError: () => {
                                toast.error(t('Failed to delete ticket'), { description: t('Please try again') });
                            },
                        });
                    }}
                />
                <Toaster />
            </div>
        </AuthenticatedLayout>
    );
}