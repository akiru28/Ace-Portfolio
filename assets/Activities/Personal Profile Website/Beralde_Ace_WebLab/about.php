<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>About</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <div class="container header-inner">
      <div class="brand">
        <div class="brand-mark">BA</div>
        <span>Ace Beralde</span>
      </div>
      <nav class="site-nav" aria-label="Main navigation">
        <a href="index.html">Home</a>
        <a href="about.html">About</a>
        <a href="contact.html">Contact</a>
        <a href="https://www.example.com" target="_blank" rel="noopener" class="primary-link">External</a>
      </nav>
    </div>
  </header>

  <main>
    <section class="page-hero">
      <div class="container page-hero-inner">
        <div>
          <div class="eyebrow">Dynamic Page</div>
          <h1 class="page-title">Today’s overview.</h1>
        </div>
      </div>
    </section>

    <section class="section">
      <div class="container about-grid">
        <div class="panel">
          <h2>Current Day</h2>
          <p><strong>PHP says:</strong> <?php echo date('l, F j, Y'); ?></p>
        </div>

        <div class="panel todo-wrap">
          <h2>To-do List</h2>
          <div class="todo-controls">
            <input id="todoInput" type="text" placeholder="Add a task" aria-label="Add a task">
            <button id="addTodo" class="button primary" type="button">Add</button>
          </div>
          <ul class="todo-list" id="todoList"></ul>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <span>© <span id="year"></span> Ace Beralde</span>
      <span><a href="index.html">Home</a> | <a href="about.html">About</a> | <a href="mailto:ace.beralde@example.com">Email</a></span>
    </div>
  </footer>

  <script>
    const storageKey = 'ace-portfolio-todos';
    const todoInput = document.getElementById('todoInput');
    const todoList = document.getElementById('todoList');
    const addTodoButton = document.getElementById('addTodo');

    function loadTodos() {
      try {
        return JSON.parse(localStorage.getItem(storageKey)) || [];
      } catch (error) {
        return [];
      }
    }

    function saveTodos(todos) {
      localStorage.setItem(storageKey, JSON.stringify(todos));
    }

    function renderTodos() {
      const todos = loadTodos();
      todoList.innerHTML = '';

      todos.forEach((item, index) => {
        const li = document.createElement('li');
        li.innerHTML = '<span>' + item + '</span>';

        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.textContent = 'Remove';
        removeBtn.addEventListener('click', () => {
          const updated = loadTodos();
          updated.splice(index, 1);
          saveTodos(updated);
          renderTodos();
        });

        li.appendChild(removeBtn);
        todoList.appendChild(li);
      });
    }

    addTodoButton.addEventListener('click', () => {
      const value = todoInput.value.trim();
      if (!value) return;

      const todos = loadTodos();
      todos.push(value);
      saveTodos(todos);
      todoInput.value = '';
      renderTodos();
    });

    todoInput.addEventListener('keydown', (event) => {
      if (event.key === 'Enter') {
        addTodoButton.click();
      }
    });

    if (!localStorage.getItem(storageKey)) {
      saveTodos(['Finish assignment', 'Review design layout', 'Prepare portfolio summary']);
    }

    renderTodos();
    document.getElementById('year').textContent = new Date().getFullYear();
  </script>
</body>
</html>
