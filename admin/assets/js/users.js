// EvoSmartMap PRO - Admin Users Page Logic
// Author: Jules

document.addEventListener('DOMContentLoaded', () => {
    const tableBody = document.getElementById('users-table-body');

    const loadUsers = async () => {
        try {
            const response = await fetchAdminAPI('../backend/api/users_list.php');
            if (!response.ok) {
                throw new Error('Failed to fetch users.');
            }
            const users = await response.json();
            renderUsers(users);
        } catch (error) {
            console.error('Error loading users:', error);
            tableBody.innerHTML = `<tr><td colspan="6">Error loading users.</td></tr>`;
        }
    };

    const renderUsers = (users) => {
        tableBody.innerHTML = ''; // Clear existing data
        if (users.length === 0) {
            tableBody.innerHTML = `<tr><td colspan="6">No users found.</td></tr>`;
            return;
        }

        users.forEach(user => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${user.id}</td>
                <td>${user.username}</td>
                <td>${user.email}</td>
                <td>${user.role}</td>
                <td>${new Date(user.created_at).toLocaleString()}</td>
                <td>
                    ${user.role !== 'admin' ? `<button class="btn-secondary make-admin-btn" data-id="${user.id}">Make Admin</button>` : ''}
                    <button class="btn-danger delete-user-btn" data-id="${user.id}">Delete</button>
                </td>
            `;
            tableBody.appendChild(row);
        });
    };

    // Event delegation for action buttons
    tableBody.addEventListener('click', async (e) => {
        const target = e.target;
        const userId = target.dataset.id;

        if (target.classList.contains('make-admin-btn')) {
            if (confirm(`Are you sure you want to make user #${userId} an admin?`)) {
                try {
                    const response = await fetchAdminAPI('../backend/api/user_make_admin.php', {
                        method: 'POST',
                        body: JSON.stringify({ user_id: userId })
                    });
                    if (!response.ok) throw new Error('Failed to update role.');
                    loadUsers(); // Reload the list
                } catch (error) {
                    alert('Error: ' + error.message);
                }
            }
        }

        if (target.classList.contains('delete-user-btn')) {
            if (confirm(`Are you sure you want to DELETE user #${userId}? This action cannot be undone.`)) {
                 try {
                    const response = await fetchAdminAPI('../backend/api/user_delete.php', {
                        method: 'POST',
                        body: JSON.stringify({ user_id: userId })
                    });
                    if (!response.ok) throw new Error('Failed to delete user.');
                    loadUsers(); // Reload the list
                } catch (error) {
                    alert('Error: ' + error.message);
                }
            }
        }
    });

    // Initial load
    loadUsers();
});
