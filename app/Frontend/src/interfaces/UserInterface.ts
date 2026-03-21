export interface RoleInterface {
	id: number;
	name: string;
}

export interface UserInterface {
	id: number;
	name: string;
	email: string;
	phone: string;
	roles: RoleInterface[];

	createdAt: string;
	updatedAt: string;
	deletedAt: string | null;
}