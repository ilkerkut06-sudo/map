// EvoSmartMap PRO - Admin Presentations Page Logic
// Author: Jules

document.addEventListener('DOMContentLoaded', () => {
    const tableBody = document.getElementById('presentations-table-body');

    const loadPresentations = async () => {
        try {
            const response = await fetchAdminAPI('../backend/api/presentations_list.php');
            if (!response.ok) {
                throw new Error('Failed to fetch presentations.');
            }
            const presentations = await response.json();
            renderPresentations(presentations);
        } catch (error) {
            console.error('Error loading presentations:', error);
            tableBody.innerHTML = `<tr><td colspan="5">Error loading presentations.</td></tr>`;
        }
    };

    const renderPresentations = (presentations) => {
        tableBody.innerHTML = ''; // Clear existing data
        if (presentations.length === 0) {
            tableBody.innerHTML = `<tr><td colspan="5">No presentations found.</td></tr>`;
            return;
        }

        presentations.forEach(p => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${p.presentation_uid}</td>
                <td>${p.title}</td>
                <td>${p.username}</td>
                <td>${new Date(p.updated_at).toLocaleString()}</td>
                <td>
                    <button class="btn-danger delete-presentation-btn" data-uid="${p.presentation_uid}">Delete</button>
                </td>
            `;
            tableBody.appendChild(row);
        });
    };

    // Event delegation for delete button
    tableBody.addEventListener('click', async (e) => {
        const target = e.target;
        const presentationUid = target.dataset.uid;

        if (target.classList.contains('delete-presentation-btn')) {
            if (confirm(`Are you sure you want to DELETE presentation UID: ${presentationUid}? This action cannot be undone.`)) {
                try {
                    const response = await fetchAdminAPI('../backend/api/presentation_delete.php', {
                        method: 'POST',
                        body: JSON.stringify({ uid: presentationUid })
                    });
                    if (!response.ok) {
                         const errorData = await response.json();
                         throw new Error(errorData.error || 'Failed to delete presentation.');
                    }
                    loadPresentations(); // Reload the list
                } catch (error) {
                    alert('Error: ' + error.message);
                }
            }
        }
    });

    // Initial load
    loadPresentations();
});
