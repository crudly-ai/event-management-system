import { BaseModel } from '@/types/crud';

export interface Payment extends BaseModel {
    registration_id: number;
    amount: string;
    payment_method: string;
    status: 'active' | 'inactive';

    created_at_formatted: string;
}

export interface PaymentFormData {
    registration_id: number | null;
    amount: string;
    payment_method: string;
    status: 'active' | 'inactive';

}

export interface PaymentIndexProps {
    registrations?: { id: number; name?: string; title?: string }[];
    registration_idOptions?: { value: string; label: string }[];
    amountOptions?: { value: string; label: string }[];
    statusOptions?: { value: string; label: string }[];

}

export interface PaymentCreateModalProps {
    open: boolean;
    onOpenChange: (open: boolean) => void;
}

export interface PaymentEditModalProps {
    open: boolean;
    onOpenChange: (open: boolean) => void;
    payment: Payment | null;
}

export interface PaymentViewModalProps {
    open: boolean;
    onOpenChange: (open: boolean) => void;
    payment: Payment | null;
    onEdit?: (payment: Payment) => void;
}