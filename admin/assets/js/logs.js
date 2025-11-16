// EvoSmartMap PRO - Admin Logs Page Logic
// Author: Jules

document.addEventListener('DOMContentLoaded', () => {
    const tableBody = document.getElementById('logs-table-body');
    const paginationControls = document.getElementById('pagination-controls');
    let currentPage = 1;

    const loadLogs = async (page = 1) => {
        try {
            const response = await fetchAdminAPI(`../backend/api/logs_list.php?page=${page}&limit=20`);
            if (!response.ok) {
                throw new Error('Failed to fetch logs.');
            }
            const data = await response.json();
            renderLogs(data.logs);
            renderPagination(data.pagination);
            currentPage = data.pagination.current_page;
        } catch (error) {
            console.error('Error loading logs:', error);
            tableBody.innerHTML = `<tr><td colspan="6">Error loading logs.</td></tr>`;
        }
    };

    const renderLogs = (logs) => {
        tableBody.innerHTML = ''; // Clear existing data
        if (!logs || logs.length === 0) {
            tableBody.innerHTML = `<tr><td colspan="6">No logs found.</td></tr>`;
            return;
        }

        logs.forEach(log => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${log.id}</td>
                <td>${log.username || `System (ID: ${log.user_id})`}</td>
                <td><span class="log-level ${log.level.toLowerCase()}">${log.level}</span></td>
                <td title="${log.message}">${log.message.substring(0, 80)}...</td>
                <td>${log.ip_address || 'N/A'}</td>
                <td>${new Date(log.created_at).toLocaleString()}</td>
            `;
            tableBody.appendChild(row);
        });
    };

    const renderPagination = (pagination) => {
        paginationControls.innerHTML = '';
        if (pagination.total_pages <= 1) return;

        let buttons = '';
        if (pagination.current_page > 1) {
            buttons += `<button data-page="${pagination.current_page - 1}">Previous</button>`;
        }

        buttons += `<span> Page ${pagination.current_page} of ${pagination.total_pages} </span>`;

        if (pagination.current_page < pagination.total_pages) {
            buttons += `<button data-page="${pagination.current_page + 1}">Next</button>`;
        }
        paginationControls.innerHTML = buttons;
    };

    paginationControls.addEventListener('click', (e) => {
        if (e.target.tagName === 'BUTTON') {
            const page = parseInt(e.target.dataset.page, 10);
            loadLogs(page);
        }
    });

    // Initial load
    loadLogs();
});
