import { BaseModel } from '@/types/crud';

export interface Ticket extends BaseModel {
    event_id: number;
    type: string;
    price: string;

    created_at_formatted: string;
}

export interface TicketFormData {
    event_id: number | null;
    type: string;
    price: string;

}

export interface TicketIndexProps {
    events?: { id: number; name?: string; title?: string }[];
    event_idOptions?: { value: string; label: string }[];
    priceOptions?: { value: string; label: string }[];

}

export interface TicketCreateModalProps {
    open: boolean;
    onOpenChange: (open: boolean) => void;
}

export interface TicketEditModalProps {
    open: boolean;
    onOpenChange: (open: boolean) => void;
    ticket: Ticket | null;
}

export interface TicketViewModalProps {
    open: boolean;
    onOpenChange: (open: boolean) => void;
    ticket: Ticket | null;
    onEdit?: (ticket: Ticket) => void;
}