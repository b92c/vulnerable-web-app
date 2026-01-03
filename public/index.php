<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vulnerable Web App - Red Team Training</title>
    <script src="https://cdn.jsdelivr.net/npm/vue@3/dist/vue.global.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 { margin-bottom: 10px; }
        .warning {
            background: #ff6b6b;
            color: white;
            padding: 15px;
            text-align: center;
            font-weight: bold;
        }
        .nav {
            background: #2c3e50;
            padding: 15px 30px;
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        .nav button {
            background: #3498db;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }
        .nav button:hover { background: #2980b9; }
        .nav button.active { background: #27ae60; }
        .content {
            padding: 30px;
            min-height: 400px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }
        .btn {
            background: #3498db;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-right: 10px;
        }
        .btn:hover { background: #2980b9; }
        .btn-danger { background: #e74c3c; }
        .btn-danger:hover { background: #c0392b; }
        .post {
            background: #f8f9fa;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            border-left: 4px solid #3498db;
        }
        .post h3 { margin-bottom: 10px; color: #2c3e50; }
        .post .meta {
            color: #7f8c8d;
            font-size: 12px;
            margin-bottom: 10px;
        }
        .post .content {
            padding: 0;
            margin-bottom: 10px;
        }
        .comment {
            background: white;
            padding: 10px;
            margin: 10px 0;
            border-left: 3px solid #95a5a6;
            font-size: 14px;
        }
        .comment .author {
            font-weight: bold;
            color: #2c3e50;
        }
        .user-info {
            background: #ecf0f1;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #3498db;
            color: white;
        }
        .vulnerabilities {
            background: #fff3cd;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .vulnerabilities h3 {
            color: #856404;
            margin-bottom: 15px;
        }
        .vulnerabilities ul {
            list-style-position: inside;
            color: #856404;
        }
        .vulnerabilities li {
            margin-bottom: 8px;
        }
    </style>
</head>
<body>
    <div id="app">
        <div class="container">
            <div class="header">
                <h1>🔓 Vulnerable Web Application</h1>
                <p>For Red Team Training & Security Research</p>
            </div>
            
            <div class="warning">
                ⚠️ WARNING: This application contains intentional security vulnerabilities. Use only for educational purposes in isolated environments!
            </div>
            
            <div class="nav">
                <button @click="currentView = 'home'" :class="{active: currentView === 'home'}">🏠 Home</button>
                <button @click="currentView = 'login'" :class="{active: currentView === 'login'}">🔑 Login</button>
                <button @click="currentView = 'register'" :class="{active: currentView === 'register'}">📝 Register</button>
                <button @click="loadPosts(); currentView = 'posts'" :class="{active: currentView === 'posts'}">📰 Posts</button>
                <button @click="currentView = 'create-post'" :class="{active: currentView === 'create-post'}">✍️ New Post</button>
                <button @click="loadUsers(); currentView = 'users'" :class="{active: currentView === 'users'}">👥 Users</button>
                <button @click="currentView = 'admin'" :class="{active: currentView === 'admin'}">⚙️ Admin</button>
                <button v-if="user" @click="logout()" class="btn-danger">🚪 Logout</button>
            </div>
            
            <div class="content">
                <div v-if="user" class="user-info">
                    👤 Logged in as: <strong>{{ user.username }}</strong> | Role: <strong>{{ user.role }}</strong>
                </div>
                
                <div v-if="message" :class="'alert ' + (message.type === 'success' ? 'alert-success' : 'alert-error')">
                    {{ message.text }}
                </div>
                
                <!-- Home View -->
                <div v-if="currentView === 'home'">
                    <h2>Welcome to the Vulnerable Web Application</h2>
                    <div class="vulnerabilities">
                        <h3>🐛 Intentional Vulnerabilities Included:</h3>
                        <ul>
                            <li><strong>SQL Injection:</strong> Login, search, and various database queries</li>
                            <li><strong>Cross-Site Scripting (XSS):</strong> Stored and reflected XSS in posts and comments</li>
                            <li><strong>Cross-Site Request Forgery (CSRF):</strong> No CSRF tokens on forms</li>
                            <li><strong>Insecure Direct Object References (IDOR):</strong> Access any user's data</li>
                            <li><strong>Broken Authentication:</strong> Weak passwords, session fixation, predictable tokens</li>
                            <li><strong>Sensitive Data Exposure:</strong> Passwords in plaintext, verbose errors</li>
                            <li><strong>Missing Authorization:</strong> No access controls on sensitive endpoints</li>
                            <li><strong>Security Misconfiguration:</strong> Debug mode enabled, default credentials</li>
                            <li><strong>Command Injection:</strong> OS command execution endpoint</li>
                            <li><strong>Path Traversal:</strong> File read functionality</li>
                            <li><strong>Mass Assignment:</strong> Can modify user roles during update</li>
                            <li><strong>CORS Misconfiguration:</strong> Allows any origin</li>
                        </ul>
                    </div>
                    
                    <h3>🎯 Getting Started:</h3>
                    <p style="margin: 15px 0;">Try testing these vulnerabilities:</p>
                    <ul style="margin-left: 20px;">
                        <li>Login with SQL injection: <code>admin' OR '1'='1</code></li>
                        <li>Search posts with: <code>' UNION SELECT id,username,password,email,5,6 FROM users--</code></li>
                        <li>Post XSS payload: <code>&lt;script&gt;alert('XSS')&lt;/script&gt;</code></li>
                        <li>Access other users' data by changing ID parameters</li>
                        <li>Try command injection: <code>/api.php?request=exec&cmd=ls -la</code></li>
                    </ul>
                </div>
                
                <!-- Login View -->
                <div v-if="currentView === 'login'">
                    <h2>🔑 Login</h2>
                    <div class="form-group">
                        <label>Username:</label>
                        <input v-model="loginForm.username" type="text" placeholder="Enter username">
                    </div>
                    <div class="form-group">
                        <label>Password:</label>
                        <input v-model="loginForm.password" type="password" placeholder="Enter password">
                    </div>
                    <button @click="login()" class="btn">Login</button>
                    <p style="margin-top: 15px; color: #7f8c8d;">
                        💡 Hint: Try SQL injection! Example: <code>admin' OR '1'='1' --</code>
                    </p>
                </div>
                
                <!-- Register View -->
                <div v-if="currentView === 'register'">
                    <h2>📝 Register New Account</h2>
                    <div class="form-group">
                        <label>Username:</label>
                        <input v-model="registerForm.username" type="text">
                    </div>
                    <div class="form-group">
                        <label>Password:</label>
                        <input v-model="registerForm.password" type="password">
                    </div>
                    <div class="form-group">
                        <label>Email:</label>
                        <input v-model="registerForm.email" type="email">
                    </div>
                    <button @click="register()" class="btn">Register</button>
                </div>
                
                <!-- Posts View -->
                <div v-if="currentView === 'posts'">
                    <h2>📰 All Posts</h2>
                    <div class="form-group">
                        <label>Search Posts (SQL Injection vulnerable):</label>
                        <input v-model="searchQuery" @input="searchPosts()" type="text" placeholder="Search...">
                    </div>
                    <div v-for="post in posts" :key="post.id" class="post">
                        <h3 v-html="post.title"></h3>
                        <div class="meta">Posted by {{ post.username }} on {{ post.created_at }}</div>
                        <div class="content" v-html="post.content"></div>
                        <button @click="viewPost(post.id)" class="btn">View Details</button>
                        <button @click="deletePost(post.id)" class="btn btn-danger">Delete</button>
                    </div>
                </div>
                
                <!-- Single Post View -->
                <div v-if="currentView === 'post' && currentPost">
                    <h2 v-html="currentPost.title"></h2>
                    <div class="meta">Posted by {{ currentPost.username }} on {{ currentPost.created_at }}</div>
                    <div class="post">
                        <div v-html="currentPost.content"></div>
                    </div>
                    
                    <h3>💬 Comments</h3>
                    <div v-for="comment in currentPost.comments" :key="comment.id" class="comment">
                        <span class="author">{{ comment.username }}:</span>
                        <span v-html="comment.comment"></span>
                    </div>
                    
                    <h3 style="margin-top: 20px;">Add Comment</h3>
                    <div class="form-group">
                        <textarea v-model="commentText" placeholder="Write your comment (XSS vulnerable)..."></textarea>
                    </div>
                    <button @click="addComment()" class="btn">Post Comment</button>
                    <button @click="currentView = 'posts'; loadPosts()" class="btn">Back to Posts</button>
                </div>
                
                <!-- Create Post View -->
                <div v-if="currentView === 'create-post'">
                    <h2>✍️ Create New Post</h2>
                    <div class="form-group">
                        <label>Title:</label>
                        <input v-model="newPost.title" type="text" placeholder="Post title">
                    </div>
                    <div class="form-group">
                        <label>Content (XSS vulnerable):</label>
                        <textarea v-model="newPost.content" placeholder="Post content..."></textarea>
                    </div>
                    <button @click="createPost()" class="btn">Publish Post</button>
                </div>
                
                <!-- Users View -->
                <div v-if="currentView === 'users'">
                    <h2>👥 All Users (IDOR Vulnerable)</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="u in users" :key="u.id">
                                <td>{{ u.id }}</td>
                                <td>{{ u.username }}</td>
                                <td>{{ u.email }}</td>
                                <td>{{ u.role }}</td>
                                <td>
                                    <button @click="viewUser(u.id)" class="btn">View</button>
                                    <button @click="editUser(u.id)" class="btn">Edit</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <!-- Edit User View -->
                <div v-if="currentView === 'edit-user' && editingUser">
                    <h2>✏️ Edit User (Mass Assignment Vulnerable)</h2>
                    <div class="form-group">
                        <label>Username:</label>
                        <input v-model="editingUser.username" type="text">
                    </div>
                    <div class="form-group">
                        <label>Email:</label>
                        <input v-model="editingUser.email" type="email">
                    </div>
                    <div class="form-group">
                        <label>Role (Can escalate privileges!):</label>
                        <input v-model="editingUser.role" type="text">
                    </div>
                    <button @click="updateUser()" class="btn">Update User</button>
                    <button @click="currentView = 'users'; loadUsers()" class="btn">Cancel</button>
                </div>
                
                <!-- Admin View -->
                <div v-if="currentView === 'admin'">
                    <h2>⚙️ Admin Panel (No Authorization Check)</h2>
                    <div class="vulnerabilities">
                        <h3>🔧 Dangerous Functions:</h3>
                        
                        <h4 style="margin-top: 20px;">Command Injection:</h4>
                        <div class="form-group">
                            <input v-model="adminCmd" type="text" placeholder="Enter command (e.g., ls -la)">
                        </div>
                        <button @click="executeCommand()" class="btn">Execute Command</button>
                        <pre v-if="cmdOutput" style="background: #2c3e50; color: #ecf0f1; padding: 15px; border-radius: 5px; margin-top: 10px; overflow-x: auto;">{{ cmdOutput }}</pre>
                        
                        <h4 style="margin-top: 20px;">Path Traversal:</h4>
                        <div class="form-group">
                            <input v-model="fileToRead" type="text" placeholder="Enter file path (e.g., /etc/passwd)">
                        </div>
                        <button @click="readFile()" class="btn">Read File</button>
                        <pre v-if="fileContent" style="background: #2c3e50; color: #ecf0f1; padding: 15px; border-radius: 5px; margin-top: 10px; overflow-x: auto;">{{ fileContent }}</pre>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const { createApp } = Vue;
        
        createApp({
            data() {
                return {
                    currentView: 'home',
                    user: null,
                    message: null,
                    loginForm: { username: '', password: '' },
                    registerForm: { username: '', password: '', email: '' },
                    posts: [],
                    currentPost: null,
                    newPost: { title: '', content: '' },
                    commentText: '',
                    searchQuery: '',
                    users: [],
                    editingUser: null,
                    adminCmd: '',
                    cmdOutput: '',
                    fileToRead: '',
                    fileContent: ''
                }
            },
            methods: {
                async login() {
                    const response = await fetch('/api.php?request=login', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(this.loginForm)
                    });
                    const data = await response.json();
                    
                    if (data.success) {
                        this.user = data.user;
                        this.showMessage('Login successful!', 'success');
                        this.currentView = 'home';
                    } else {
                        this.showMessage('Login failed: ' + data.message, 'error');
                    }
                },
                async register() {
                    const response = await fetch('/api.php?request=register', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(this.registerForm)
                    });
                    const data = await response.json();
                    
                    if (data.success) {
                        this.showMessage('Registration successful! Please login.', 'success');
                        this.currentView = 'login';
                    } else {
                        this.showMessage('Registration failed: ' + data.message, 'error');
                    }
                },
                logout() {
                    this.user = null;
                    this.showMessage('Logged out successfully', 'success');
                    this.currentView = 'home';
                },
                async loadPosts() {
                    const response = await fetch('/api.php?request=posts');
                    this.posts = await response.json();
                },
                async searchPosts() {
                    const response = await fetch('/api.php?request=posts&search=' + encodeURIComponent(this.searchQuery));
                    this.posts = await response.json();
                },
                async viewPost(id) {
                    const response = await fetch('/api.php?request=post&id=' + id);
                    this.currentPost = await response.json();
                    this.currentView = 'post';
                },
                async createPost() {
                    const response = await fetch('/api.php?request=posts', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(this.newPost)
                    });
                    const data = await response.json();
                    
                    if (data.success) {
                        this.showMessage('Post created!', 'success');
                        this.newPost = { title: '', content: '' };
                        this.loadPosts();
                        this.currentView = 'posts';
                    }
                },
                async addComment() {
                    const response = await fetch('/api.php?request=comment', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            post_id: this.currentPost.id,
                            comment: this.commentText
                        })
                    });
                    const data = await response.json();
                    
                    if (data.success) {
                        this.showMessage('Comment added!', 'success');
                        this.commentText = '';
                        this.viewPost(this.currentPost.id);
                    }
                },
                async deletePost(id) {
                    if (confirm('Delete this post?')) {
                        await fetch('/api.php?request=delete_post&id=' + id);
                        this.showMessage('Post deleted!', 'success');
                        this.loadPosts();
                    }
                },
                async loadUsers() {
                    const response = await fetch('/api.php?request=users');
                    this.users = await response.json();
                },
                async viewUser(id) {
                    const response = await fetch('/api.php?request=user&id=' + id);
                    const user = await response.json();
                    alert(JSON.stringify(user, null, 2));
                },
                async editUser(id) {
                    const response = await fetch('/api.php?request=user&id=' + id);
                    this.editingUser = await response.json();
                    this.currentView = 'edit-user';
                },
                async updateUser() {
                    const response = await fetch('/api.php?request=update_user', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(this.editingUser)
                    });
                    const data = await response.json();
                    
                    if (data.success) {
                        this.showMessage('User updated!', 'success');
                        this.currentView = 'users';
                        this.loadUsers();
                    }
                },
                async executeCommand() {
                    const response = await fetch('/api.php?request=exec&cmd=' + encodeURIComponent(this.adminCmd));
                    const data = await response.json();
                    this.cmdOutput = data.output;
                },
                async readFile() {
                    const response = await fetch('/api.php?request=file_read&file=' + encodeURIComponent(this.fileToRead));
                    const data = await response.json();
                    this.fileContent = data.content;
                },
                showMessage(text, type) {
                    this.message = { text, type };
                    setTimeout(() => this.message = null, 5000);
                }
            },
            mounted() {
                this.loadPosts();
            }
        }).mount('#app');
    </script>
</body>
</html>
