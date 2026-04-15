import { BaseModel } from '@/types/crud';

export interface Event extends BaseModel {
    category_id: number;
    title: string;
    date: string;
    time: string;
    location: string;
    capacity: string;
    status: 'active' | 'inactive';
    description: string;

    created_at_formatted: string;
}

export interface EventFormData {
    category_id: number | null;
    title: string;
    date: string;
    time: string;
    location: string;
    capacity: string;
    status: 'active' | 'inactive';
    description: string;

}

export interface EventIndexProps {
    eventCategories?: { id: number; name?: string; title?: string }[];
    category_idOptions?: { value: string; label: string }[];
    dateOptions?: { value: string; label: string }[];
    timeOptions?: { value: string; label: string }[];
    statusOptions?: { value: string; label: string }[];

}

export interface EventCreateModalProps {
    open: boolean;
    onOpenChange: (open: boolean) => void;
}

export interface EventEditModalProps {
    open: boolean;
    onOpenChange: (open: boolean) => void;
    event: Event | null;
}

export interface EventViewModalProps {
    open: boolean;
    onOpenChange: (open: boolean) => void;
    event: Event | null;
    onEdit?: (event: Event) => void;
}