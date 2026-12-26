export type OutletOption = {
    id: number;
    name: string;
};

export type User = {
    id: number;
    name: string;
    email: string;
    avatar?: string;
    email_verified_at: string | null;
    two_factor_enabled?: boolean;
    role?: string;
    is_active?: boolean;
    outlet_id?: number | null;
    outlet?: OutletOption | null;
    permission_list?: string[];
    created_at: string;
    updated_at: string;
    [key: string]: unknown;
};

export type Auth = {
    user: User | null;
    role: string | null;
    permissions: string[];
    home: string;
    outlet: OutletOption | null;
    outlets: OutletOption[];
};

export type Passkey = {
    id: number;
    name: string;
    authenticator: string | null;
    created_at_diff: string;
    last_used_at_diff: string | null;
};

export type TwoFactorConfigContent = {
    title: string;
    description: string;
    buttonText: string;
};
