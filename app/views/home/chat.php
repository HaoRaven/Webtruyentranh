<?php require_once __DIR__ . '/../layout/header.php'; ?>

<style>
    :root {
        --primary-gold: #D4AF37;
        --dark-gold: #b8962d;
        --bg-paper: #fdfcf0; 
    }

    .chat-container { background: var(--bg-paper); padding: 40px 0; min-height: 85vh; }
    
    .chat-wrapper {
        background: #fff;
        border: none !important;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important;
        border-radius: 15px !important;
    }

    /* Sidebar */
    .chat-sidebar { background: #212529; color: #fff; }
    .sidebar-header { background: #1a1d20; border-bottom: 1px solid #343a40; }
    
    .list-group-item {
        background: transparent !important;
        color: rgba(255,255,255,0.7) !important;
        border: none !important;
        padding: 12px 20px !important;
        transition: 0.3s;
        cursor: pointer;
        display: block;
        text-decoration: none;
    }

    .list-group-item:hover {
        background: rgba(212, 175, 55, 0.1) !important;
        color: var(--primary-gold) !important;
    }

    .list-group-item.active {
        background: var(--primary-gold) !important;
        color: #000 !important;
        font-weight: bold;
    }

    /* Admin Toggle Header */
    .admin-toggle-btn {
        background: #1a1d20;
        color: var(--primary-gold);
        cursor: pointer;
        transition: 0.3s;
        border-bottom: 1px solid #333;
    }
    .admin-toggle-btn:hover { background: #2c3136; }

    /* Khung Chat */
    .chat-header { background: #fff; border-bottom: 2px solid var(--bg-paper); color: #333; }
    #chatBox {
        background: var(--bg-paper) !important;
        background-image: radial-gradient(#d1d1d1 0.5px, transparent 0.5px);
        background-size: 20px 20px;
    }

    /* Tin nhắn */
    .msg-bubble { max-width: 75%; padding: 10px 18px; font-size: 0.95rem; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    .msg-me { background: var(--primary-gold) !important; color: #000 !important; border-radius: 20px 20px 0 20px !important; }
    .msg-them { background: #fff !important; color: #333 !important; border-radius: 20px 20px 20px 0 !important; border: 1px solid #eee !important; }
    
    .btn-gold { background: var(--primary-gold); border: none; color: #000; font-weight: bold; }
    .btn-gold:hover { background: var(--dark-gold); color: #fff; }
    .form-chat-input { border-radius: 30px !important; padding-left: 20px; border: 1px solid #eee !important; }
</style>

<div class="chat-container">
    <div class="container">
        <div class="row chat-wrapper overflow-hidden" style="height: 75vh;">
            <div class="col-md-3 chat-sidebar p-0 d-flex flex-column">
                <div class="p-3 sidebar-header d-flex justify-content-between align-items-center">
                    <span class="text-uppercase fw-bold small tracking-wider" style="color: var(--primary-gold)">Hội Nhóm</span>
                    <button class="btn btn-sm btn-gold rounded-circle" data-bs-toggle="modal" data-bs-target="#newGroup">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
                
                <div class="overflow-auto flex-grow-1">
                    <?php if($_SESSION['user']['role'] === 'admin'): ?>
                        <div class="p-3 admin-toggle-btn d-flex justify-content-between align-items-center" onclick="toggleCustomerList()">
                            <span class="small fw-bold text-uppercase"><i class="fas fa-users-cog me-2"></i> Khách hàng cần hỗ trợ</span>
                            <i class="fas fa-chevron-down" id="toggleIcon"></i>
                        </div>

                        <div id="customerListContainer">
                            <?php if (!empty($adminRoomsList)): ?>
                                <?php foreach ($adminRoomsList as $admRoom): ?>
                                    <a href="index.php?controller=chat&action=index&room_id=<?= $admRoom['id'] ?>" 
                                       class="list-group-item <?= ($roomId == $admRoom['id']) ? 'active' : '' ?>">
                                        <i class="fas fa-user-circle me-2"></i> <?= htmlspecialchars($admRoom['name']) ?>
                                    </a>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <small class="d-block p-3 text-muted italic">Chưa có khách hàng nào.</small>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="px-3 py-2 small text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Hỗ trợ Admin</div>
                        <?php if (isset($adminRoom)): ?>
                            <a href="index.php?controller=chat&action=index&room_id=<?= $adminRoom['id'] ?>" 
                               class="list-group-item <?= ($roomId == $adminRoom['id']) ? 'active' : '' ?>">
                                <i class="fas fa-headset me-2"></i> Chat với Admin
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                    
                    <div class="px-3 py-2 mt-2 small text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Nhóm thảo luận</div>
                    <?php if (!empty($groupRooms)): ?>
                        <?php foreach ($groupRooms as $gr): ?>
                            <a href="index.php?controller=chat&action=index&room_id=<?= $gr['id'] ?>" 
                               class="list-group-item <?= ($roomId == $gr['id']) ? 'active' : '' ?>">
                                <i class="fas fa-users me-2"></i> <?= htmlspecialchars($gr['name']) ?>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-md-9 d-flex flex-column p-0">
                 <div class="p-3 chat-header fw-bold d-flex align-items-center">
                    <i class="fas fa-comments me-2 text-warning"></i>
                    Kênh: 
                    <?php 
                        // Sửa lỗi tiêu đề kênh thông minh
                        $displayName = "Phòng thảo luận";
                        if ($_SESSION['user']['role'] === 'admin') {
                            if (isset($adminRoomsList)) {
                                foreach ($adminRoomsList as $adm) {
                                    if ($adm['id'] == $roomId) { $displayName = $adm['name']; break; }
                                }
                            }
                        } else {
                            $displayName = (isset($adminRoom) && $roomId == $adminRoom['id']) ? "Hỗ trợ mua hàng" : "Thảo luận cộng đồng";
                        }
                        
                        // Kiểm tra trong danh sách nhóm nếu vẫn là mặc định
                        if ($displayName == "Phòng thảo luận" || $displayName == "Thảo luận cộng đồng") {
                            foreach ($groupRooms as $gr) {
                                if ($gr['id'] == $roomId) { $displayName = $gr['name']; break; }
                            }
                        }
                        echo htmlspecialchars($displayName);
                    ?>
                 </div>

                 <div class="flex-grow-1 p-4 overflow-auto" id="chatBox">
                    <?php if(empty($messages)): ?>
                        <div class="text-center mt-5 text-muted">
                            <i class="fas fa-ghost fa-3x mb-3 opacity-20"></i>
                            <p>Chưa có tin nhắn nào trong kênh này.</p>
                        </div>
                    <?php endif; ?>

                    <?php foreach ($messages as $m): ?>
                        <div class="mb-4 <?= ($m['user_id'] == $_SESSION['user']['id']) ? 'text-end' : '' ?>">
                            <small class="d-block mb-1 text-muted fw-bold" style="font-size: 0.75rem;">
                                <?= htmlspecialchars($m['fullname']) ?>
                            </small>
                            <div class="msg-bubble d-inline-block <?= ($m['user_id'] == $_SESSION['user']['id']) ? 'msg-me' : 'msg-them' ?>">
                                <?= nl2br(htmlspecialchars($m['message'])) ?>
                            </div>
                            <div class="text-muted" style="font-size: 0.65rem; margin-top: 2px;">
                                <?= date('H:i', strtotime($m['created_at'])) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                 </div>

                 <div class="p-3 bg-white border-top">
                     <form action="index.php?controller=chat&action=send" method="POST" onsubmit="this.querySelector('button').disabled=true;">
                        <input type="hidden" name="room_id" value="<?= $roomId ?>">
                        <div class="input-group">
                            <input type="text" name="message" class="form-control form-chat-input bg-light" placeholder="Nhập tin nhắn..." required autocomplete="off">
                            <button class="btn btn-gold px-4 ms-2 rounded-pill shadow-sm" type="submit">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                     </form>
                 </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="newGroup" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="index.php?controller=chat&action=createGroup" method="POST" class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title fw-bold">Tạo Nhóm Thảo Luận</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <label class="form-label fw-bold">Tên nhóm</label>
                <input type="text" name="group_name" class="form-control p-2" placeholder="Ví dụ: Hội yêu thích truyện tranh..." required>
            </div>
            <div class="modal-footer border-0">
                <button type="submit" class="btn btn-gold w-100 py-2 rounded-3">TẠO NHÓM NGAY</button>
            </div>
        </form>
    </div>
</div>

<script>
    // Tự động cuộn xuống cuối chat
    var obj = document.getElementById("chatBox");
    if(obj) { obj.scrollTop = obj.scrollHeight; }

    // Hiệu ứng đóng/mở danh sách khách hàng dành cho Admin
    function toggleCustomerList() {
        const container = document.getElementById('customerListContainer');
        const icon = document.getElementById('toggleIcon');
        if (container.style.display === "none") {
            container.style.display = "block";
            icon.className = "fas fa-chevron-down";
        } else {
            container.style.display = "none";
            icon.className = "fas fa-chevron-right";
        }
    }
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>