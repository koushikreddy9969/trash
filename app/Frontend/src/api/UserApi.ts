import { ref } from 'vue';
import axios from 'axios';
import { UserModel } from '../models/UserModel';
import type { UserInterface } from '../interfaces/UserInterface';

export const useUsers = () => {
	const users = ref<UserInterface[]>([]);
	const loading = ref(false);
	const meta = ref<any>(null);

	const fetchUsers = async (page = 1) => {
		try {
			loading.value = true;

			const res = await axios.get(`/api/users?page=${page}`);

			users.value = res.data.data.map((u: any) =>
				UserModel.fromResponse(u)
			);

			meta.value = res.data.meta;
		} catch (err) {
			console.error(err);
		} finally {
			loading.value = false;
		}
	};

	return {
		users,
		meta,
		loading,
		fetchUsers,
	};
};