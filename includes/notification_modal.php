<!-- Universal Notification Modal -->
<div class="modal fade" id="notificationModal" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.2);">
            <!-- Header akan diubah sesuai tipe notifikasi -->
            <div class="modal-header" id="notifHeader" style="border-radius: 12px 12px 0 0; border: none;">
                <h5 class="modal-title" id="notifTitle">
                    <i class="fas fa-info-circle" id="notifIcon"></i> 
                    <span id="notifTitleText">Notifikasi</span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" style="color: white; opacity: 0.8;">
                    <span>&times;</span>
                </button>
            </div>
            
            <!-- Body dengan pesan -->
            <div class="modal-body" style="padding: 30px; text-align: center;">
                <div id="notifIcon2" style="font-size: 60px; margin-bottom: 20px;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h4 id="notifMessage" style="margin-bottom: 15px; font-weight: 600;">Pesan Notifikasi</h4>
                <p id="notifDetail" style="color: #666; margin-bottom: 0;"></p>
            </div>
            
            <!-- Footer dengan tombol -->
            <div class="modal-footer" style="border-top: 1px solid #e9ecef; justify-content: center;">
                <button type="button" class="btn btn-primary" id="notifButton" style="border-radius: 8px; padding: 10px 30px;">
                    <i class="fas fa-check"></i> OK
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Fungsi untuk menampilkan notifikasi modal
function showNotification(type, title, message, detail = '', redirectUrl = null) {
    const modal = $('#notificationModal');
    const header = $('#notifHeader');
    const icon = $('#notifIcon');
    const icon2 = $('#notifIcon2');
    const titleText = $('#notifTitleText');
    const messageEl = $('#notifMessage');
    const detailEl = $('#notifDetail');
    const button = $('#notifButton');
    
    // Reset classes
    header.removeClass('bg-success bg-danger bg-warning bg-info');
    icon2.find('i').removeClass('fa-check-circle fa-times-circle fa-exclamation-triangle fa-info-circle');
    
    // Set style berdasarkan tipe
    switch(type) {
        case 'success':
            header.css('background', 'linear-gradient(135deg, #11998e 0%, #38ef7d 100%)');
            icon.removeClass().addClass('fas fa-check-circle');
            icon2.find('i').addClass('fa-check-circle').css('color', '#11998e');
            titleText.text(title || 'Berhasil');
            button.removeClass('btn-danger btn-warning btn-info').addClass('btn-success');
            break;
            
        case 'error':
            header.css('background', 'linear-gradient(135deg, #f5576c 0%, #f093fb 100%)');
            icon.removeClass().addClass('fas fa-times-circle');
            icon2.find('i').addClass('fa-times-circle').css('color', '#f5576c');
            titleText.text(title || 'Gagal');
            button.removeClass('btn-success btn-warning btn-info').addClass('btn-danger');
            break;
            
        case 'warning':
            header.css('background', 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)');
            icon.removeClass().addClass('fas fa-exclamation-triangle');
            icon2.find('i').addClass('fa-exclamation-triangle').css('color', '#f093fb');
            titleText.text(title || 'Peringatan');
            button.removeClass('btn-success btn-danger btn-info').addClass('btn-warning');
            break;
            
        case 'info':
        default:
            header.css('background', 'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)');
            icon.removeClass().addClass('fas fa-info-circle');
            icon2.find('i').addClass('fa-info-circle').css('color', '#4facfe');
            titleText.text(title || 'Informasi');
            button.removeClass('btn-success btn-danger btn-warning').addClass('btn-info');
            break;
    }
    
    // Set pesan
    messageEl.text(message);
    detailEl.text(detail);
    
    // Set redirect jika ada
    if(redirectUrl) {
        button.off('click').on('click', function() {
            window.location.href = redirectUrl;
        });
        modal.off('hidden.bs.modal').on('hidden.bs.modal', function() {
            window.location.href = redirectUrl;
        });
    } else {
        button.off('click').on('click', function() {
            modal.modal('hide');
        });
        modal.off('hidden.bs.modal');
    }
    
    // Tampilkan modal
    modal.modal('show');
}

// Auto show notification dari PHP session
<?php if(isset($_SESSION['notification'])): ?>
    $(document).ready(function() {
        showNotification(
            '<?php echo $_SESSION['notification']['type']; ?>',
            '<?php echo $_SESSION['notification']['title']; ?>',
            '<?php echo addslashes($_SESSION['notification']['message']); ?>',
            '<?php echo isset($_SESSION['notification']['detail']) ? addslashes($_SESSION['notification']['detail']) : ''; ?>',
            <?php echo isset($_SESSION['notification']['redirect']) ? "'" . $_SESSION['notification']['redirect'] . "'" : 'null'; ?>
        );
    });
    <?php unset($_SESSION['notification']); ?>
<?php endif; ?>
</script>

<style>
#notificationModal .modal-header {
    color: white;
}

#notificationModal .modal-header .close {
    color: white;
    opacity: 0.8;
}

#notificationModal .modal-header .close:hover {
    opacity: 1;
}

#notifIcon2 {
    animation: scaleIn 0.5s ease-out;
}

@keyframes scaleIn {
    0% {
        transform: scale(0);
        opacity: 0;
    }
    50% {
        transform: scale(1.1);
    }
    100% {
        transform: scale(1);
        opacity: 1;
    }
}
</style>
