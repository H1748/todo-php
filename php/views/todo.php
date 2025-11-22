<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>シンプルTODOアプリ</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: #f5f7fa;
            color: #333;
            line-height: 1.6;
            padding: 20px;
            max-width: 800px;
            margin: 0 auto;
        }
        
        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
        }
        
        .add-form {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        input, select, button {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        
        input[type="text"] {
            width: 100%;
        }
        
        .form-row {
            display: flex;
            gap: 10px;
        }
        
        .form-row input, .form-row select {
            flex: 1;
        }
        
        button {
            background: #3498db;
            color: white;
            border: none;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        button:hover {
            background: #2980b9;
        }
        
        .stats {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            text-align: center;
        }
        
        .stats span {
            margin: 0 15px;
        }
        
        .controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .filters, .sorting {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .filter-btn, .sort-select {
            padding: 8px 15px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .filter-btn:hover, .sort-select:hover {
            background: #f8f9fa;
        }
        
        .filter-active {
            background: #3498db;
            color: white;
            border-color: #3498db;
        }
        
        .task-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        
        .task-item {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border-left: 4px solid #3498db;
        }
        
        .task-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 10px;
        }
        
        .task-content {
            flex: 1;
        }
        
        .task-text {
            font-size: 16px;
            margin-bottom: 5px;
        }
        
        .completed .task-text {
            text-decoration: line-through;
            color: #7f8c8d;
        }
        
        .task-meta {
            font-size: 14px;
            color: #7f8c8d;
        }
        
        .priority {
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 12px;
            color: white;
            margin-left: 10px;
        }
        
        .priority-urgent { background: #e74c3c; }
        .priority-high { background: #e67e22; }
        .priority-medium { background: #f39c12; }
        .priority-low { background: #27ae60; }
        
        .expired {
            color: #e74c3c;
            font-weight: bold;
        }
        
        .task-actions {
            display: flex;
            gap: 5px;
        }
        
        .action-btn {
            padding: 5px 10px;
            font-size: 14px;
            border-radius: 5px;
        }
        
        .complete-btn { background: #27ae60; }
        .edit-btn { background: #f39c12; }
        .delete-btn { background: #e74c3c; }
        
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #7f8c8d;
        }
        
        @media (max-width: 600px) {
            .controls {
                flex-direction: column;
                align-items: stretch;
            }
            
            .form-row {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <h1>📝 シンプルTODOリスト</h1>

    <!-- 追加フォーム -->
    <form action="/add" method="POST" class="add-form">
        <div class="form-group">
            <input type="text" name="task" placeholder="新しいタスクを入力..." required>
        </div>
        <div class="form-row">
            <input type="date" name="due_date">
            <select name="priority">
                <option value="low">低優先度</option>
                <option value="medium" selected>中優先度</option>
                <option value="high">高優先度</option>
                <option value="urgent">緊急</option>
            </select>
            <button type="submit">追加</button>
        </div>
    </form>

    <!-- 統計情報 -->
    <div class="stats">
        <?php
        // 統計情報の取得
        $total = $pdo->query("SELECT COUNT(*) FROM todos")->fetchColumn();
        $completed = $pdo->query("SELECT COUNT(*) FROM todos WHERE is_completed = 1")->fetchColumn();
        $expired = $pdo->query("SELECT COUNT(*) FROM todos WHERE due_date < CURDATE() AND is_completed = 0")->fetchColumn();
        ?>
        <span><strong>全タスク:</strong> <?= $total ?></span>
        <span><strong>完了:</strong> <?= $completed ?></span>
        <span><strong>期限切れ:</strong> <span class="expired"><?= $expired ?></span></span>
    </div>

    <!-- フィルターとソート -->
    <div class="controls">
        <div class="filters">
            <a href="/?filter=all&sort=<?= $sort ?>" class="filter-btn <?= $filter === 'all' ? 'filter-active' : '' ?>">すべて</a>
            <a href="/?filter=active&sort=<?= $sort ?>" class="filter-btn <?= $filter === 'active' ? 'filter-active' : '' ?>">未完了</a>
            <a href="/?filter=completed&sort=<?= $sort ?>" class="filter-btn <?= $filter === 'completed' ? 'filter-active' : '' ?>">完了済み</a>
            <a href="/?filter=expired&sort=<?= $sort ?>" class="filter-btn <?= $filter === 'expired' ? 'filter-active' : '' ?>">期限切れ</a>
        </div>
        
        

    <!-- タスク一覧 -->
    <div class="task-list">
        <?php if (empty($todos)): ?>
            <div class="empty-state">
                <?= $filter === 'expired' ? '期限切れのタスクはありません 🎉' : 'タスクがありません' ?>
            </div>
        <?php else: ?>
            <?php foreach ($todos as $todo): ?>
                <?php
                $isExpired = !$todo['is_completed'] && $todo['due_date'] && strtotime($todo['due_date']) < time();
                
                $taskItemClass = $todo['is_completed'] ? 'completed' : '';
                ?>
                
                <div class="task-item <?= $taskItemClass ?>">
                    <div class="task-header">
                        <div class="task-content">
                            <div class="task-text">
                                <?= htmlspecialchars($todo['task'], ENT_QUOTES, 'UTF-8') ?>
                                <span class="priority <?= $priorityClass ?>">
                                    <?= $todo['priority'] === 'urgent' ? '緊急' : 
                                        ($todo['priority'] === 'high' ? '高' : 
                                        ($todo['priority'] === 'medium' ? '中' : '低')) ?>
                                </span>
                            </div>
                            
                            <div class="task-meta">
                                <?php if($todo['due_date']): ?>
                                    <span class="<?= $isExpired ? 'expired' : '' ?>">
                                        期限：<?= htmlspecialchars($todo['due_date'], ENT_QUOTES, 'UTF-8') ?>
                                        <?= $isExpired ? '⚠️' : '' ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="task-actions">
                            <!-- 完了トグルボタン -->
                            <form action="/complete" method="POST" style="display:inline;">
                                <input type="hidden" name="id" value="<?= $todo['id'] ?>">
                                <button type="submit" class="action-btn complete-btn">
                                    <?= $todo['is_completed'] ? '戻す' : '完了' ?>
                                </button>
                            </form>

                            <!-- 編集ボタン -->
                            <form action="/edit" method="GET" style="display:inline;">
                                <input type="hidden" name="id" value="<?= $todo['id'] ?>">
                                <button type="submit" class="action-btn edit-btn">編集</button>
                            </form>

                            <!-- 削除ボタン -->
                            <form action="/delete" method="POST" style="display:inline;">
                                <input type="hidden" name="id" value="<?= $todo['id'] ?>">
                                <button type="submit" class="action-btn delete-btn">削除</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>