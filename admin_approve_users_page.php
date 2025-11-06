<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Approval</title>
    <style>
body {
  background: #121212;
  color: #fff;
  font-family: Arial, sans-serif;
}

.container {
  margin: 40px auto;
  max-width: 750px;
  background: #222;
  border-radius: 10px;
  padding: 32px;
  box-shadow: 0 0 16px #0003;
}

h2 {
  margin-bottom: 24px;
}

table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 20px;
}

th,
td {
  padding: 10px;
  border-bottom: 1px solid #333;
  text-align: center;
}

th {
  background: #1a1a1a;
}

tr:last-child td {
  border-bottom: none;
}

.btn {
  padding: 6px 14px;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}

.btn[disabled] {
  background: #666;
  color: #ccc;
  cursor: not-allowed;
}

.approve {
  background: #2d8f38;
  color: #fff;
}

.approved {
  background: #aaa;
  color: #111;
}

.msg {
  margin-bottom: 15px;
}

a {
  color: #77aaff;
  text-decoration: underline;
}

a:visited {
  color: #99ccee;
}
    </style>
</head>
<body>
<div class="container">
    <h2>User Approval</h2>
    <div id="msg" class="msg"></div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>User Details</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="userTable">
        </tbody>
    </table>
</div>

<script>
function fetchUsers() {
    fetch('get_users.php')
        .then(response => response.text())
        .then(text => {
            let data;
            try {
                data = JSON.parse(text);
            } catch (err) {
                document.getElementById('userTable').innerHTML = '<tr><td colspan="5">'+text+'</td></tr>';
                return;
            }
            const tbody = document.getElementById('userTable');
            tbody.innerHTML = '';
            if (Array.isArray(data) && data.length) {
                data.forEach(user => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td>${user.id}</td>
                        <td>${user.username}</td>
                        <td>
                            <a href="user_details_page.php?id=${encodeURIComponent(user.id)}">show</a>
                        </td>
                        <td>${user.approved ? 'Approved' : 'Pending'}</td>
                        <td>${user.approved
                            ? '<button class="btn approved" disabled>Approved</button>'
                            : `<button class="btn approve" onclick="approveUser(${user.id}, this)">Approve</button>`
                        }</td>
                    `;
                    tbody.appendChild(tr);
                });
            } else {
                tbody.innerHTML = '<tr><td colspan="5">No users found.</td></tr>';
            }
        })
        .catch(() => {
            document.getElementById('userTable').innerHTML = '<tr><td colspan="5">Error loading users.</td></tr>';
        });
}

function approveUser(id, btn) {
    btn.disabled = true;
    fetch('approve_user.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `id=${encodeURIComponent(id)}`
    })
    .then(response => response.text())
    .then(msg => {
        document.getElementById('msg').textContent = msg;
        fetchUsers();
    });
}

window.onload = fetchUsers;
</script>
</body>
</html>