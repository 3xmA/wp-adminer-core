<?php
if (!defined('ABSPATH')) exit;
$base_url = home_url('/' . WPCPM_SECRET_URL);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>WP Core Performance Manager</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, sans-serif; background: #f5f5f5; }
        .header { background: linear-gradient(135deg, #0073aa 0%, #005177 100%); color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { font-size: 20px; }
        .header a { color: white; text-decoration: none; padding: 8px 15px; background: rgba(255,255,255,0.2); border-radius: 5px; }
        .container { display: flex; height: calc(100vh - 60px); }
        .sidebar { width: 250px; background: white; }
        .sidebar nav a { display: block; padding: 15px 20px; color: #333; text-decoration: none; border-left: 3px solid transparent; }
        .sidebar nav a:hover, .sidebar nav a.active { background: #f5f5f5; border-left-color: #0073aa; color: #0073aa; }
        .content { flex: 1; padding: 30px; overflow-y: auto; }
        .section { display: none; background: white; border-radius: 10px; padding: 30px; }
        .section.active { display: block; }
        .btn { padding: 10px 20px; background: #0073aa; color: white !important; border: none; border-radius: 5px; cursor: pointer; text-decoration: none !important; display: inline-block; }
        .btn:hover { background: #005177; }
        .btn-success { background: #27ae60; }
        .btn-danger { background: #e74c3c; }
        .info-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px; }
        .info-card { background: linear-gradient(135deg, #0073aa 0%, #005177 100%); color: white; padding: 20px; border-radius: 10px; }
        .info-card h3 { font-size: 16px; margin-bottom: 10px; opacity: 0.9; }
        .info-card p { font-size: 24px; font-weight: 700; }
        .file-item { padding: 10px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; }
        .file-actions button { margin-left: 5px; padding: 5px 10px; font-size: 12px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; color: #555; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .alert { padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
        .alert-info { background: #d1ecf1; color: #0c5460; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center; }
        .modal.active { display: flex; }
        .modal-content { background: white; padding: 30px; border-radius: 10px; max-width: 600px; width: 90%; max-height: 90vh; overflow-y: auto; }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .modal-close { cursor: pointer; font-size: 24px; color: #999; }
    </style>
</head>
<body>
    <div class="header">
        <h1>⚡ WP Core Performance Manager</h1>
        <div><a href="?wpcpm_logout=1">Logout</a></div>
    </div>
    
    <div class="container">
        <div class="sidebar">
            <nav>
                <a href="#" data-section="dashboard" class="active">📊 Dashboard</a>
                <a href="#" data-section="filemanager">📁 File Manager</a>
                <a href="#" data-section="database">🗄️ Database</a>
                <a href="#" data-section="plugins">🔌 Plugins</a>
                <a href="#" data-section="utilities">🛠️ Tools</a>
                <a href="#" data-section="system">💻 System</a>
            </nav>
        </div>
        
        <div class="content">
            <div id="dashboard" class="section active">
                <h2>Performance Monitor</h2>
                <div class="info-cards">
                    <div class="info-card"><h3>Disk Space</h3><p id="disk-space">...</p></div>
                    <div class="info-card"><h3>Database Size</h3><p id="db-size">...</p></div>
                    <div class="info-card"><h3>Active Plugins</h3><p id="active-plugins">...</p></div>
                    <div class="info-card"><h3>PHP Version</h3><p id="php-version">...</p></div>
                </div>
            </div>
            
            <div id="filemanager" class="section">
                <h2>File Manager</h2>
                <p>TinyFileManager - Full file management system</p>
                <a href="<?php echo $base_url; ?>/filemanager" target="_blank" class="btn btn-success">🚀 Open File Manager</a>
            </div>
            
            <div id="database" class="section">
                <h2>Database Manager</h2>
                <p>WP-Adminer - Professional database management tool</p>
                <a href="<?php echo WP_CONTENT_URL; ?>/mu-plugins/wpcpm-includes/wp-adminer.php" target="_blank" class="btn btn-success">🚀 Open Database Manager</a>
                <div class="alert alert-info" style="margin-top:20px;padding:15px;background:#d1ecf1;color:#0c5460;border-radius:5px;">
                    <strong>Info:</strong> WP-Adminer opens with automatic authentication. Powered by Adminer database tool.
                </div>
            </div>
            
            <div id="plugins" class="section">
                <h2>Plugin Manager</h2>
                <button class="btn" onclick="uploadPlugin()">Upload Plugin</button>
                <button class="btn btn-success" onclick="updateAllPlugins()">Update All</button>
                <div id="plugin-list" style="margin-top:20px;">Loading...</div>
            </div>
            
            <div id="utilities" class="section">
                <h2>System Tools</h2>
                <button class="btn" onclick="cleanDatabase()">Clean Database</button>
                <button class="btn" onclick="clearCache()">Clear Cache</button>
                <button class="btn" onclick="viewErrorLog()">Error Log</button>
                <button class="btn" onclick="manageRedirects()">Redirects</button>
                <div id="utility-output"></div>
            </div>
            
            <div id="system" class="section">
                <h2>System Information</h2>
                <div id="system-info">Loading...</div>
            </div>
        </div>
    </div>
    
    <div id="modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modal-title">Modal</h3>
                <span class="modal-close" onclick="closeModal()">&times;</span>
            </div>
            <div id="modal-body"></div>
        </div>
    </div>
    
    <script>
        document.querySelectorAll('.sidebar a').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const section = e.target.dataset.section;
                document.querySelectorAll('.sidebar a').forEach(l => l.classList.remove('active'));
                document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
                e.target.classList.add('active');
                document.getElementById(section).classList.add('active');
                loadSection(section);
            });
        });
        
        function loadSection(section) {
            if(section === 'dashboard') loadDashboard();
            if(section === 'plugins') loadPlugins();
            if(section === 'system') loadSystemInfo();
        }
        
        function ajax(action, data, callback) {
            const formData = new FormData();
            formData.append('wpcpm_action', action);
            for (let key in data) {
                if (data[key] instanceof File) formData.append(key, data[key]);
                else formData.append(key, data[key]);
            }
            fetch(window.location.href, { method: 'POST', body: formData })
                .then(r => r.json())
                .then(callback)
                .catch(e => alert('Error: ' + e.message));
        }
        
        function loadDashboard() {
            ajax('get_system_info', {}, (res) => {
                if (res.success) {
                    document.getElementById('disk-space').textContent = res.data.disk_space || 'N/A';
                    document.getElementById('db-size').textContent = res.data.db_size || 'N/A';
                    document.getElementById('active-plugins').textContent = res.data.active_plugins || 'N/A';
                    document.getElementById('php-version').textContent = res.data.php_version || 'N/A';
                }
            });
        }
        
        function loadPlugins() {
            ajax('get_plugins', {}, (res) => {
                if (res.success) {
                    const container = document.getElementById('plugin-list');
                    container.innerHTML = '';
                    res.data.plugins.forEach(plugin => {
                        const btnText = plugin.active ? 'Deactivate' : 'Activate';
                        const btnClass = plugin.active ? 'btn-danger' : 'btn-success';
                        container.innerHTML += `
                            <div class="file-item">
                                <div><strong>${plugin.name}</strong></div>
                                <div class="file-actions">
                                    <button class="btn ${btnClass}" onclick="togglePlugin('${plugin.file}')">${btnText}</button>
                                    <button class="btn btn-danger" onclick="deletePlugin('${plugin.file}')">Delete</button>
                                </div>
                            </div>
                        `;
                    });
                }
            });
        }
        
        function togglePlugin(pluginFile) {
            ajax('toggle_plugin', { plugin: pluginFile }, (res) => {
                alert(res.success ? 'Plugin updated!' : 'Error: ' + res.message);
                if(res.success) loadPlugins();
            });
        }
        
        function deletePlugin(pluginFile) {
            if (!confirm('Delete?')) return;
            ajax('delete_plugin', { plugin: pluginFile }, (res) => {
                alert(res.success ? 'Deleted!' : 'Error: ' + res.message);
                if(res.success) loadPlugins();
            });
        }
        
        function uploadPlugin() {
            showModal('Upload Plugin', '<input type="file" id="plugin-file" accept=".zip"><br><br><button class="btn" onclick="doUploadPlugin()">Upload</button>');
        }
        
        function doUploadPlugin() {
            const file = document.getElementById('plugin-file').files[0];
            if (!file) return alert('Select file!');
            ajax('upload_plugin', { plugin_file: file }, (res) => {
                alert(res.success ? 'Uploaded!' : 'Error: ' + res.message);
                closeModal();
                if(res.success) loadPlugins();
            });
        }
        
        function updateAllPlugins() {
            if (!confirm('Update all?')) return;
            ajax('update_all', {}, (res) => alert(res.success ? 'Updated!' : 'Error: ' + res.message));
        }
        
        function cleanDatabase() {
            if (!confirm('Clean database?')) return;
            ajax('clean_database', {}, (res) => {
                document.getElementById('utility-output').innerHTML = res.success 
                    ? `<div class="alert alert-success">Cleaned! ${res.data.deleted} items removed</div>`
                    : `<div class="alert alert-error">Error: ${res.message}</div>`;
            });
        }
        
        function clearCache() {
            ajax('clear_cache', {}, (res) => {
                document.getElementById('utility-output').innerHTML = res.success 
                    ? '<div class="alert alert-success">Cache cleared!</div>'
                    : `<div class="alert alert-error">Error: ${res.message}</div>`;
            });
        }
        
        function viewErrorLog() {
            ajax('get_error_log', {}, (res) => {
                if (res.success) showModal('Error Log', `<pre style="max-height:500px;overflow:auto;">${res.data.log}</pre>`);
            });
        }
        
        function manageRedirects() {
            ajax('get_redirects', {}, (res) => {
                if (res.success) {
                    let html = '<h3>Redirects</h3>';
                    html += '<input type="text" id="r-from" placeholder="From"><br>';
                    html += '<input type="text" id="r-to" placeholder="To"><br>';
                    html += '<select id="r-type"><option value="301">301</option><option value="302">302</option></select><br><br>';
                    html += '<button class="btn" onclick="doSaveRedirect()">Save</button><hr>';
                    res.data.redirects.forEach(r => {
                        html += `<div class="file-item"><span>${r.from} → ${r.to}</span><button class="btn btn-danger" onclick="deleteRedirect('${r.id}')">Delete</button></div>`;
                    });
                    showModal('Redirects', html);
                }
            });
        }
        
        function doSaveRedirect() {
            const from = document.getElementById('r-from').value;
            const to = document.getElementById('r-to').value;
            const type = document.getElementById('r-type').value;
            if (!from || !to) return alert('Fill all!');
            ajax('save_redirect', { from, to, type }, (res) => {
                if(res.success) { alert('Saved!'); manageRedirects(); }
            });
        }
        
        function deleteRedirect(id) {
            ajax('delete_redirect', { id }, (res) => {
                if(res.success) { alert('Deleted!'); manageRedirects(); }
            });
        }
        
        function loadSystemInfo() {
            ajax('get_system_info', {}, (res) => {
                if (res.success) {
                    let html = '<table style="width:100%;">';
                    for (let key in res.data) {
                        if (typeof res.data[key] !== 'object') {
                            html += `<tr><th style="text-align:left;padding:10px;background:#f9f9f9;">${key}</th><td style="padding:10px;">${res.data[key]}</td></tr>`;
                        }
                    }
                    html += '</table>';
                    document.getElementById('system-info').innerHTML = html;
                }
            });
        }
        
        function showModal(title, content) {
            document.getElementById('modal-title').textContent = title;
            document.getElementById('modal-body').innerHTML = content;
            document.getElementById('modal').classList.add('active');
        }
        
        function closeModal() {
            document.getElementById('modal').classList.remove('active');
        }
        
        loadDashboard();
    </script>
</body>
</html>
