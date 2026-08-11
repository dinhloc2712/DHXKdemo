{{-- Modal: Publish/Push Block To Other Pages --}}
<div id="publishBlockModal" class="modal fade" tabindex="-1" aria-labelledby="publishBlockModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content rounded-4 shadow border-0">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="publishBlockModalLabel">
                    <i class="fas fa-bullhorn me-2 text-primary"></i>Xuất bản tới Trang khác
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body pt-2">
                <div class="alert alert-info border-0 rounded-3 small">
                    <i class="fas fa-info-circle me-1"></i> Tính năng này sẽ đem block bản thảo hiện tại ở trang này đi
                    ghi đè lên các block đích ở trang khác. Chú ý: Dữ liệu ở các block đích sẽ bị mất vĩnh viễn và bị
                    thay thế!
                </div>

                {{-- Step 1: Choose source block --}}
                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted text-uppercase" style="font-size:0.75rem;">1. Chọn
                        Block nguồn từ trang hiện tại</label>
                    <select id="publishBlock-sourceSelect" class="form-select border-primary shadow-sm"
                        onchange="publishBlockLoadTargets()">
                        <option value="">-- Chọn Khối (Block) --</option>
                        <!-- Biến này được fill từ Alpine JS -->
                        <template x-for="(block, index) in blocks" :key="block.uid">
                            <option :value="index" :data-type="block.type"
                                x-text="(index + 1) + '. ' + getBlockName(block.type)"></option>
                        </template>
                    </select>
                </div>

                {{-- Target Loader --}}
                <div id="publishBlock-loading" class="text-center py-4 d-none">
                    <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                    <span class="ms-2 small text-muted">Đang tải danh sách trang đích...</span>
                </div>

                {{-- Step 2: Choose target blocks --}}
                <div id="publishBlock-targetList" class="d-none">
                    <label class="form-label small fw-bold text-muted text-uppercase" style="font-size:0.75rem;">2. Chọn
                        các block đích để Ghi đè (Replace)</label>

                    <div class="input-group input-group-sm mb-3 shadow-sm rounded">
                        <button type="button" class="btn btn-outline-primary fw-bold"
                            onclick="publishBlockSmartSelect()"
                            title="Tự động chọn các block đích có cùng Loại và cùng Thứ tự xuất hiện tương tự block nguồn">
                            <i class="fas fa-magic me-1"></i>Chọn thông minh
                        </button>
                        <span class="input-group-text bg-white border-end-0"><i
                                class="fas fa-search text-muted"></i></span>
                        <input type="text" id="publishBlock-search" class="form-control border-start-0 ps-0"
                            placeholder="Lọc trang đích..." oninput="publishBlockFilterTargets(this.value)">
                    </div>

                    <div id="publishBlock-items" class="d-flex flex-column gap-3"
                        style="max-height:400px;overflow-y:auto; overflow-x:hidden;">
                        {{-- Rendered by JS --}}
                    </div>
                </div>

                {{-- Empty state --}}
                <div id="publishBlock-empty" class="text-center py-4 text-muted d-none">
                    <i class="fas fa-inbox fa-2x opacity-25 mb-2"></i>
                    <div class="small">Chưa tải được danh sách hoặc không có trang nào khác.</div>
                </div>
            </div>

            <div class="modal-footer border-0 pt-0 bg-light rounded-bottom-4">
                <button type="button" class="btn btn-light rounded-pill px-4 border shadow-sm"
                    data-bs-dismiss="modal">Trở về</button>
                <button type="button" id="publishBlock-submitBtn"
                    class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" @click="publishBlockSubmit()" disabled>
                    <i class="fas fa-paper-plane me-1"></i>Xuất bản ngay
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    (function() {
        var _targetData = [];
        var _currentPostId = '{{ $post->id }}';
        var _sourceUrl = '{{ route('admin.posts.blocks-source') }}';

        // Open modal
        window.openPublishBlockModal = function() {
            document.getElementById('publishBlock-sourceSelect').value = '';
            document.getElementById('publishBlock-targetList').classList.add('d-none');
            document.getElementById('publishBlock-loading').classList.remove('d-none');
            document.getElementById('publishBlock-empty').classList.add('d-none');
            document.getElementById('publishBlock-submitBtn').disabled = true;

            var modal = new bootstrap.Modal(document.getElementById('publishBlockModal'));
            modal.show();

            // Fetch targets automatically
            fetch(_sourceUrl + '?exclude=' + _currentPostId, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(r => r.json())
                .then(function(data) {
                    _targetData = data;
                    document.getElementById('publishBlock-loading').classList.add('d-none');
                })
                .catch(function() {
                    document.getElementById('publishBlock-loading').classList.add('d-none');
                    document.getElementById('publishBlock-empty').classList.remove('d-none');
                });
        };

        window.publishBlockLoadTargets = function() {
            var srcSelect = document.getElementById('publishBlock-sourceSelect');
            var container = document.getElementById('publishBlock-targetList');
            var itemsDiv = document.getElementById('publishBlock-items');

            if (!srcSelect.value) {
                container.classList.add('d-none');
                document.getElementById('publishBlock-submitBtn').disabled = true;
                return;
            }

            container.classList.remove('d-none');
            publishBlockUpdateBtn();

            // Build HTML for target posts mapping
            var html = '';
            _targetData.forEach(function(post) {
                if (post.blocks.length === 0) return; // Skip empty pages

                html +=
                    '<div class="card border border-light shadow-sm target-post-item" data-title="' +
                    post.title.toLowerCase() + '">';
                html +=
                    '<div class="card-header bg-light py-2 px-3 fw-bold small text-dark"><i class="fas fa-file-alt text-primary me-2"></i>' +
                    post.title + '</div>';
                html += '<div class="list-group list-group-flush">';

                post.blocks.forEach(function(block) {
                    html +=
                        '<label class="list-group-item d-flex align-items-center gap-3 py-2 cursor-pointer border-bottom-0" style="cursor:pointer; background: #fff;">';
                    html +=
                        '<input type="checkbox" class="form-check-input publish-block-chk" value="' +
                        block.id + '" onchange="publishBlockUpdateBtn()">';
                    html += '<span class="fw-semibold" style="font-size:0.85rem;">' + block
                        .label + '</span>';
                    html +=
                        '<span class="badge bg-secondary bg-opacity-10 text-secondary ms-auto" style="font-size:0.65rem;">Thứ tự ' +
                        (block.order + 1) + '</span>';
                    html += '</label>';
                });
                html += '</div></div>';
            });

            itemsDiv.innerHTML = html;
            document.getElementById('publishBlock-search').value = '';
        }

        window.publishBlockFilterTargets = function(val) {
            val = val.toLowerCase();
            document.querySelectorAll('.target-post-item').forEach(function(el) {
                if (el.getAttribute('data-title').includes(val)) {
                    el.style.display = 'block';
                } else {
                    el.style.display = 'none';
                }
            });
        }

        window.publishBlockSmartSelect = function() {
            var srcSelect = document.getElementById('publishBlock-sourceSelect');
            if (!srcSelect.value) {
                alert('Vui lòng chọn Block nguồn trước!');
                return;
            }

            var selectedOption = srcSelect.options[srcSelect.selectedIndex];
            var sourceType = selectedOption.getAttribute('data-type');

            if (!sourceType) {
                alert('Không lấy được loại block từ trình duyệt.');
                return;
            }

            // Determine which N-th block of this type the source is by counting previous options
            var sameTypeIndex = 0;
            for (var i = 1; i < srcSelect.selectedIndex; i++) { // start from 1 to skip "-- Chọn Khối --"
                if (srcSelect.options[i].getAttribute('data-type') === sourceType) {
                    sameTypeIndex++;
                }
            }

            var targetIdsToSelect = [];

            // Find the matching block in target posts
            _targetData.forEach(function(post) {
                var blocksOfSameType = post.blocks.filter(b => b.type === sourceType);
                if (blocksOfSameType[sameTypeIndex]) {
                    targetIdsToSelect.push(blocksOfSameType[sameTypeIndex].id);
                }
            });

            // Update checkboxes
            var foundCount = 0;
            document.querySelectorAll('.publish-block-chk').forEach(function(chk) {
                var val = parseInt(chk.value);
                if (targetIdsToSelect.includes(val)) {
                    chk.checked = true;
                    foundCount++;
                } else {
                    chk.checked = false;
                }
            });

            publishBlockUpdateBtn();

            if (foundCount > 0) {
                if (typeof Toast !== 'undefined') {
                    Toast.fire({
                        icon: 'success',
                        title: 'Đã tự động chọn ' + foundCount + ' block đích tương tự!'
                    });
                } else {
                    alert('Đã tự động chọn ' + foundCount + ' block đích tương tự!');
                }
            } else {
                if (typeof Toast !== 'undefined') {
                    Toast.fire({
                        icon: 'info',
                        title: 'Không tìm thấy block đích nào tương tự ở các trang khác.'
                    });
                } else {
                    alert('Không tìm thấy block đích nào tương tự ở các trang khác.');
                }
            }
        }

        window.publishBlockUpdateBtn = function() {
            var any = document.querySelectorAll('.publish-block-chk:checked').length > 0;
            document.getElementById('publishBlock-submitBtn').disabled = !any;
        };
    })();
</script>
