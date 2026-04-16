export interface User {
    id: number
    first_name: string
    last_name: string
    full_name: string
    email: string
    locale: string
    status: 'active' | 'inactive' | 'suspended'
    roles: string[]
    workspaces: UserWorkspace[]
    workspace_ids?: number[]
    department?: UserDepartment
    department_id?: number | null
    position?: string | null
    is_sales_representative: boolean

    territories?: Region[]
    avatar_url?: string
    last_login_at?: string
    login_count?: number
    receive_notifications: boolean
    created_at: string
    updated_at: string
}

export interface Region {
    id: number
    name: string
    country_id: number
}


export interface Country {
    id: number
    name: string
    code: string
}

export interface UserWorkspace {
    id: number
    name: string
    code: string
    country_id: number
    country: {
        name: string
        iso2: string
    }
}

export interface UserDepartment {
    id: number
    name: string
    code: string
    roles: string[]
    parent_id?: number | null
}

export interface UserFilters {
    search?: string
    status?: string
    role?: string
    position?: string
    department_id?: number
    sort_by?: string
    sort_direction?: 'asc' | 'desc'
    per_page?: number
    page?: number
}

export interface PaginatedUsers {
    data: User[]
    current_page: number
    last_page: number
    per_page: number
    total: number
    from: number
    to: number
}

export interface UserStats {
    total: number
    active: number
    inactive: number
    pending_invitations: number
}

export interface Invitation {
    id: number
    email: string
    first_name: string
    last_name: string
    full_name: string
    department_id: number
    department: UserDepartment
    position?: string | null
    roles: string[]
    workspace_ids: number[]
    workspaces: UserWorkspace[]
    expires_at: string
    created_at: string
    status: 'pending' | 'expired' | 'accepted'
}

