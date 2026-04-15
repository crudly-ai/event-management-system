import { BaseModel } from '@/types/crud';

export interface Attendee extends BaseModel {
    name: string;
    email: string;
    phone: string;

    created_at_formatted: string;
}

export interface AttendeeFormData {
    name: string;
    email: string;
    phone: string;

}

export interface AttendeeIndexProps {

}

export interface AttendeeCreateModalProps {
    open: boolean;
    onOpenChange: (open: boolean) => void;
}

export interface AttendeeEditModalProps {
    open: boolean;
    onOpenChange: (open: boolean) => void;
    attendee: Attendee | null;
}

export interface AttendeeViewModalProps {
    open: boolean;
    onOpenChange: (open: boolean) => void;
    attendee: Attendee | null;
    onEdit?: (attendee: Attendee) => void;
}