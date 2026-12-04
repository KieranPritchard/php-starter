document.addEventListener('DOMContentLoaded', () => {
    // Helper to display toast feedback with a safe fallback if showEchoToast is not defined
    function notifyToast(message, variant = 'success') {
        if (typeof window.showEchoToast === 'function') {
            window.showEchoToast(message, variant);
        } else {
            console.log(`[${variant}] ${message}`);
        }
    }

    // Sends a JSON POST request to cms_api.php and validates the response
    async function postJson(payload) {
        // Sends the request to the cms api
        const response = await fetch('/dorset-divers/includes/php/cms_api.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        });

        // Creates a variable to store the data from the response
        let data;
        try {
            // Stores the response in data
            data = await response.json();
        } catch {
            // Handles errors
            const error = new Error(`Invalid JSON response from server (HTTP ${response.status}).`);
            error.variant = 'danger';
            throw error;
        }

        // Checks if the response is good
        if (!response.ok || !data.ok) {
            const error = new Error(data.message || 'Request failed.');
            error.variant = data.variant || 'danger';
            throw error;
        }

        // Returns the data
        return data;
    }

    // Handles inline Save and Delete clicks on table rows
    document.addEventListener('click', async (event) => {
        // Gets the row the event happened to
        const row = event.target.closest('tr[data-row-id]');
        if (!row) return;

        // Stores the id and section
        const id = Number.parseInt(row.dataset.rowId, 10);
        const section = row.dataset.section;

        // Checks if the row has metadata
        if (!Number.isInteger(id) || id < 1 || !section) {
            notifyToast('Missing or invalid row metadata.', 'danger');
            return;
        }

        // Save inline edits for the current row
        const saveBtn = event.target.closest('.save-row-btn');
        if (saveBtn) {
            // Stores the values in a object
            const values = {};
            row.querySelectorAll('.inline-field').forEach((field) => {
                const col = field.dataset.col;
                if (col) {
                    values[col] = field.value;
                }
            });

            // Disables the save button
            saveBtn.disabled = true;

            // Attempts post to the api
            try {
                const data = await postJson({
                    action: 'update',
                    section,
                    id,
                    ...values
                });
                notifyToast(data.message || `Saved row #${id}.`, data.variant || 'success');
            } catch (err) {
                notifyToast(err.message || 'Failed to save row.', err.variant || 'danger');
            } finally {
                saveBtn.disabled = false;
            }
            return;
        }

        // Delete the current row after confirmation
        const delBtn = event.target.closest('.delete-row-btn');
        if (delBtn) {
            if (!window.confirm(`Delete record #${id} from ${section}?`)) return;

            delBtn.disabled = true;
            try {
                const data = await postJson({
                    action: 'delete',
                    section,
                    id
                });
                row.remove();
                notifyToast(data.message || `Deleted row #${id}.`, data.variant || 'success');
            } catch (err) {
                notifyToast(err.message || 'Failed to delete row.', err.variant || 'danger');
                delBtn.disabled = false;
            }
        }
    });

    // Add / remove dynamic columns inside the New Table modal (if present)
    const columnsBuilder = document.getElementById('columnsBuilder');
    const addColumnBtn = document.getElementById('addColumnBtn');

    addColumnBtn?.addEventListener('click', () => {
        if (!columnsBuilder) return;

        const div = document.createElement('div');
        div.className = 'row g-2 column-row';
        div.innerHTML = `
            <div class="col-6">
                <input type="text" class="form-control form-control-sm col-name" placeholder="column_name" pattern="[a-z0-9_]+" required>
            </div>
            <div class="col-4">
                <select class="form-select form-select-sm col-type">
                    <option value="VARCHAR(255)">Text (VARCHAR 255)</option>
                    <option value="TEXT">Long Text (TEXT)</option>
                    <option value="INT">Integer (INT)</option>
                    <option value="DECIMAL(10,2)">Price / Decimal (10,2)</option>
                </select>
            </div>
            <div class="col-2 text-end">
                <button type="button" class="btn btn-sm btn-outline-danger remove-col-btn" aria-label="Remove column">&times;</button>
            </div>
        `;
        columnsBuilder.appendChild(div);
    });

    columnsBuilder?.addEventListener('click', (event) => {
        if (!event.target.closest('.remove-col-btn')) return;
        const rows = columnsBuilder.querySelectorAll('.column-row');
        if (rows.length > 1) {
            event.target.closest('.column-row')?.remove();
        }
    });
});
