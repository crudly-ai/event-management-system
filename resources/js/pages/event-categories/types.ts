import { BaseModel } from '@/types/crud';

export interface EventCategory extends BaseModel {
    name: string;
    description: string;
    status: 'active' | 'inactive';

    created_at_formatted: string;
}

export interface EventCategoryFormData {
    name: string;
    description: string;
    status: 'active' | 'inactive';

}

export interface EventCategoryIndexProps {
    statusOptions?: { value: string; label: string }[];

}

export interface EventCategoryCreateModalProps {
    open: boolean;
    onOpenChange: (open: boolean) => void;
}

export interface EventCategoryEditModalProps {
    open: boolean;
    onOpenChange: (open: boolean) => void;
    eventCategory: EventCategory | null;
}

export interface EventCategoryViewModalProps {
    open: boolean;
    onOpenChange: (open: boolean) => void;
    eventCategory: EventCategory | null;
    onEdit?: (eventCategory: EventCategory) => void;
}