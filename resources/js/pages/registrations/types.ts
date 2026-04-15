import { BaseModel } from '@/types/crud';

export interface Registration extends BaseModel {
    event_id: number;
    attendee_id: number;
    ticket_id: number;
    status: 'active' | 'inactive';

    created_at_formatted: string;
}

export interface RegistrationFormData {
    event_id: number | null;
    attendee_id: number | null;
    ticket_id: number | null;
    status: 'active' | 'inactive';

}

export interface RegistrationIndexProps {
    events?: { id: number; name?: string; title?: string }[];
    event_idOptions?: { value: string; label: string }[];
    attendees?: { id: number; name?: string; title?: string }[];
    attendee_idOptions?: { value: string; label: string }[];
    tickets?: { id: number; name?: string; title?: string }[];
    ticket_idOptions?: { value: string; label: string }[];
    statusOptions?: { value: string; label: string }[];

}

export interface RegistrationCreateModalProps {
    open: boolean;
    onOpenChange: (open: boolean) => void;
}

export interface RegistrationEditModalProps {
    open: boolean;
    onOpenChange: (open: boolean) => void;
    registration: Registration | null;
}

export interface RegistrationViewModalProps {
    open: boolean;
    onOpenChange: (open: boolean) => void;
    registration: Registration | null;
    onEdit?: (registration: Registration) => void;
}