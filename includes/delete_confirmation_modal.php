<!-- Delete Confirmation Modal with Type Confirmation -->
<style>
.delete-modal-input.is-valid {
    border-color: #28a745;
    background-color: #d4edda;
}

.delete-modal-input.is-invalid {
    border-color: #dc3545;
    background-color: #f8d7da;
}

.delete-modal-input {
    transition: all 0.3s ease;
}
</style>

<script>
// Fungsi untuk membuat modal konfirmasi hapus dengan input ketikan
function createDeleteModal(config) {
    // config = {
    //     id: 'unique-id',
    //     title: 'Konfirmasi Hapus',
    //     data: { key: 'value', ... },
    //     deleteUrl: 'proses_hapus.php?id=123',
    //     confirmText: 'HAPUS' (default)
    // }
    
    const modalId = 'deleteModal_' + config.id;
    const confirmText = config.confirmText || 'HAPUS';
    
    // Buat HTML tabel data
    let dataRows = '';
    for(let key in config.data) {
        dataRows += `
            <tr>
                <td width="120"><strong>${key}</strong></td>
                <td>: ${config.data[key]}</td>
            </tr>
        `;
    }
    
    // Buat modal HTML
    const modalHTML = `
        <div class="modal fade" id="${modalId}" tabindex="-1" role="dialog" data-backdrop="static">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="border-radius: 12px; border: none;">
                    <div class="modal-header" style="background: linear-gradient(135deg, #f5576c 0%, #f093fb 100%); color: white; border-radius: 12px 12px 0 0;">
                        <h5 class="modal-title">
                            <i class="fas fa-exclamation-triangle"></i> ${config.title}
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" style="color: white; opacity: 0.8;">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding: 25px;">
                        <div class="alert alert-danger" style="border-radius: 8px;">
                            <i class="fas fa-exclamation-circle"></i> 
                            <strong>Perhatian!</strong> Data akan dihapus permanen dan tidak dapat dikembalikan!
                        </div>
                        
                        <table class="table table-borderless" style="margin-bottom: 20px;">
                            ${dataRows}
                        </table>
                        
                        <div class="alert alert-warning" style="border-radius: 8px; margin-bottom: 15px;">
                            <i class="fas fa-keyboard"></i> 
                            <strong>Ketik "${confirmText}"</strong> (huruf besar semua) untuk mengkonfirmasi
                        </div>
                        
                        <input type="text" 
                               class="form-control delete-modal-input" 
                               id="confirmInput_${config.id}" 
                               placeholder="Ketik ${confirmText}"
                               style="border-radius: 8px; text-align: center; font-weight: bold; font-size: 18px; padding: 12px;"
                               autocomplete="off"
                               autofocus>
                        <small class="form-text text-muted text-center" style="display: block; margin-top: 8px;">
                            <i class="fas fa-info-circle"></i> Ketik persis seperti yang diminta
                        </small>
                    </div>
                    <div class="modal-footer" style="border-top: 1px solid #e9ecef;">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 8px;">
                            <i class="fas fa-times"></i> Batal
                        </button>
                        <button type="button" 
                                class="btn btn-danger" 
                                id="btnDelete_${config.id}"
                                style="border-radius: 8px;"
                                disabled>
                            <i class="fas fa-trash"></i> Ya, Hapus Permanen
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Append modal ke body jika belum ada
    if($('#' + modalId).length === 0) {
        $('body').append(modalHTML);
        
        // Event listener untuk input
        $('#confirmInput_' + config.id).on('input', function() {
            const input = $(this).val();
            const btn = $('#btnDelete_' + config.id);
            
            if(input === confirmText) {
                btn.prop('disabled', false);
                $(this).removeClass('is-invalid').addClass('is-valid');
            } else {
                btn.prop('disabled', true);
                $(this).removeClass('is-valid');
                if(input.length > 0) {
                    $(this).addClass('is-invalid');
                } else {
                    $(this).removeClass('is-invalid');
                }
            }
        });
        
        // Event listener untuk tombol hapus
        $('#btnDelete_' + config.id).on('click', function() {
            window.location.href = config.deleteUrl;
        });
        
        // Reset saat modal ditutup
        $('#' + modalId).on('hidden.bs.modal', function() {
            $('#confirmInput_' + config.id).val('').removeClass('is-valid is-invalid');
            $('#btnDelete_' + config.id).prop('disabled', true);
        });
        
        // Auto focus input saat modal dibuka
        $('#' + modalId).on('shown.bs.modal', function() {
            $('#confirmInput_' + config.id).focus();
        });
    }
    
    // Tampilkan modal
    $('#' + modalId).modal('show');
}

// Shortcut function untuk hapus dengan data sederhana
function confirmDelete(id, title, data, deleteUrl) {
    createDeleteModal({
        id: id,
        title: title,
        data: data,
        deleteUrl: deleteUrl,
        confirmText: 'HAPUS'
    });
}
</script>
