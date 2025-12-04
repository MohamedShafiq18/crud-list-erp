<!DOCTYPE html>
    <html lang="en">
        <head>
            <meta charset="UTF-8">
            <title>CRUD List</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        </head>

        <body class="p-4">
            <div class="container">
                <h2 class="mb-3">To Do List</h2>

                <form id="taskForm" class="mb-4">
                    <input type="hidden" id="taskId">
                    <div class="mb-2">
                        <input type="text" id="title" class="form-control" placeholder="Title" required>
                    </div>
                    <div class="mb-2">
                        <textarea id="description" class="form-control" placeholder="Description"></textarea>
                    </div>
                    <div class="text-end">
                        <button class="btn btn-primary" type="submit">Save</button>
                    </div>
                </form>

                <table class="table table-bordered" id="taskTable">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Action</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>

            <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
            <script>
                function loadTasks() {
                    $.get("/tasks/fetch", function(data) {
                        let rows = '';
                        data.forEach((task, index) => {
                            rows += `<tr data-id="${task.id}">
                            <td>${index+1}</td>
                            <td>${task.title}</td>
                            <td>${task.description || ''}</td>
                            <td>
                                <button class="btn btn-sm btn-warning edit">Edit</button>
                                <button class="btn btn-sm btn-danger delete">Delete</button>
                            </td>
                            <td>${(new Date(task.created_at)).toLocaleDateString() || ''}</td>
                        </tr>`;
                        });
                        $('#taskTable tbody').html(rows);
                    });
                }

                $(function() {
                    loadTasks();
                    $('#taskForm').submit(function(e) {
                        e.preventDefault();
                        const id = $('#taskId').val();
                        const method = id ? 'PUT' : 'POST';
                        const url = id ? `/tasks/${id}` : '/tasks';
                        const payload = {
                            title: $('#title').val(),
                            description: $('#description').val(),
                            _token: '{{ csrf_token() }}'
                        };
                        if (id) payload._method = 'PUT';

                        $.ajax({
                            url,
                            method: 'POST',
                            data: payload,
                            success: () => {
                                $('#taskForm')[0].reset();
                                $('#taskId').val('');
                                loadTasks();
                            }
                        });
                    });

                    $(document).on('click', '.edit', function() {
                        const row = $(this).closest('tr');
                        $('#taskId').val(row.data('id'));
                        $('#title').val(row.find('td:eq(1)').text());
                        $('#description').val(row.find('td:eq(2)').text());
                    });

                    $(document).on('click', '.delete', function() {
                        if (!confirm("Delete this task?")) return;
                        const id = $(this).closest('tr').data('id');
                        $.ajax({
                            url: `/tasks/${id}`,
                            type: 'POST',
                            data: {
                                _method: 'DELETE',
                                _token: '{{ csrf_token() }}'
                            },
                            success: loadTasks
                        });
                    });
                });
            </script>
        </body>
    </html>