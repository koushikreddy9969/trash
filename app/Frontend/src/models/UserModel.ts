import type { UserInterface,RoleInterface } from "../interfaces/UserInterface";

export class UserModel implements UserInterface {
	constructor(
		public id: number,
		public name: string,
		public email: string,
		public phone: string,
		public roles: RoleInterface[],
		public createdAt: string,
		public updatedAt: string,
		public deletedAt: string | null
	) {}

	public static fromResponse(response: any): UserInterface {
		return {
			id: response.id,
			name: response.name,
			email: response.email,
			phone: response.phone,
			roles: response.roles ?? [],
			createdAt: response.createdAt,
			updatedAt: response.updatedAt,
			deletedAt: response.deletedAt,
		};
	}
}