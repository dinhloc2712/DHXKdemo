@extends('layouts.admin')

@section('title', 'Thiết kế: ' . $post->title)

@section('styles')
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <style>
        .builder-block {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid transparent;
            position: relative;
        }

        .builder-block:hover {
            border-color: #4e73df;
            background-color: #f8f9fc;
        }

        .block-tools {
            position: absolute;
            top: -15px;
            right: 15px;
            z-index: 10;
            opacity: 0;
            transition: opacity 0.2s;
        }

        .builder-block:hover .block-tools {
            opacity: 1;
        }

        .ghost {
            opacity: 0.5;
            background: #c8ebfb;
        }

        .draggable-handle {
            cursor: move;
        }

        .block-preview {
            min-height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px dashed #cbd5e1;
            border-radius: 8px;
            background: #fff;
        }
    </style>
@endsection

@section('content')
    <div x-data="postBuilder()" x-init="init()">
        @include('admin.posts.partials.edit.header')

        <div class="row">
            @include('admin.posts.partials.edit.sidebar')
            @include('admin.posts.partials.edit.editor')
        </div>

        @include('admin.posts.partials.edit.seo_modal')
        @include('admin.posts.partials.edit.edit_block_modal')
        @include('admin.posts.partials.edit.copy_block_modal')
        @include('admin.posts.partials.edit.publish_block_modal')

        <x-admin.media-picker-modal id="mediaPickerModal" />
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script src="https://cdn.tiny.cloud/1/bfc0ulvfo0qc9sk6dj9lheh9hd2c4c78t2nys85amgq72h4r/tinymce/8/tinymce.min.js "
        referrerpolicy="origin" crossorigin="anonymous"></script>
    <script>
        function generateSlug(str) {
            return str.toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/[đĐ]/g, 'd')
                .replace(/([^0-9a-z-\s])/g, '-')
                .replace(/(\s+)/g, '-')
                .replace(/-+/g, '-')
                .replace(/^-+|-+$/g, '');
        }

        let isManuallyEdited = true;

        function updateSettingsSlug() {
            if (isManuallyEdited) return;
            const titleInput = document.getElementById('post-settings-title');
            const slugInput = document.getElementById('post-settings-slug');
            if (!titleInput || !slugInput) return;

            const titleVal = titleInput.value;
            const titleSlug = generateSlug(titleVal);
            
            const categorySelect = document.getElementById('post-category-select');
            let categorySlug = '';
            if (categorySelect && categorySelect.value) {
                const selectedOpt = categorySelect.options[categorySelect.selectedIndex];
                if (selectedOpt && selectedOpt.getAttribute('data-slug')) {
                    categorySlug = selectedOpt.getAttribute('data-slug');
                }
            }
            
            let finalSlug = titleSlug;
            if (categorySlug && titleSlug) {
                finalSlug = categorySlug + '/' + titleSlug;
            }
            slugInput.value = finalSlug;
        }

        document.addEventListener('DOMContentLoaded', function() {
            if (document.getElementById('post-category-select')) {
                const ts = new TomSelect('#post-category-select', {
                    create: false,
                    sortField: {
                        field: "$order",
                        direction: "asc"
                    }
                });
                ts.on('change', function() {
                    updateSettingsSlug();
                });
            }

            const settingsTitle = document.getElementById('post-settings-title');
            if (settingsTitle) {
                settingsTitle.addEventListener('input', updateSettingsSlug);
            }

            const settingsSlug = document.getElementById('post-settings-slug');
            if (settingsSlug) {
                settingsSlug.addEventListener('input', function() {
                    isManuallyEdited = true;
                });
            }

            const btnSyncSlug = document.getElementById('btn-sync-slug');
            if (btnSyncSlug) {
                btnSyncSlug.addEventListener('click', function() {
                    isManuallyEdited = false;
                    updateSettingsSlug();
                });
            }
        });

        // Sửa lỗi không click/nhập được liệu ở Model TinyMCE khi dùng trong Bootstrap Modal
        document.addEventListener('focusin', (e) => {
            if (e.target.closest(".tox-tinymce, .tox-tinymce-aux, .moxman-window, .tam-assetmanager-root") !==
                null) {
                e.stopImmediatePropagation();
            }
        });

        function postBuilder() {
            return {
                blocks: {!! $post->blocks->map(function ($b) {
                        return [
                            'id' => $b->id,
                            'uid' => $b->id ?: uniqid('new_'),
                            'type' => $b->type,
                            'content' => $b->content ?: (object) [],
                        ];
                    })->toJson() !!},
                jobPostings: {!! \App\Models\JobPosting::select('id', 'name')->get()->toJson() !!},
                tours: {!! \App\Models\Tour::where('status', 'open')->select('id', 'name', 'duration')->get()->toJson() !!},
                saving: false,
                activePickerTarget: null,
                editingBlock: null,

                init() {
                    const el = document.getElementById('blocks-container');
                    Sortable.create(el, {
                        handle: '.draggable-handle',
                        animation: 200,
                        ghostClass: 'ghost',
                        dataIdAttr: 'data-uid',
                        onEnd: (evt) => {
                            // Get items with data-uid in the new order from DOM
                            const uids = Array.from(el.querySelectorAll('.builder-block')).map(item => item
                                .getAttribute('data-uid'));

                            // Rebuild the array based on the new physical order
                            const newOrderedBlocks = uids.map(uid => {
                                return this.blocks.find(b => String(b.uid) === String(uid));
                            }).filter(b => b !== undefined);

                            // To force Alpine.js to sync the DOM correctly with these indices,
                            // we clear and then set the array in the next tick.
                            this.blocks = [];
                            this.$nextTick(() => {
                                this.blocks = newOrderedBlocks;
                            });
                        }
                    });

                    // Lắng nghe sự kiện từ Media Picker
                    window.addEventListener('on-post-builder-media-selected', (e) => {
                        if (!this.activePickerTarget) return;

                        const {
                            index,
                            field,
                            append
                        } = this.activePickerTarget;
                        this.activePickerTarget = null; // Reset ngay lập tức để tránh double action

                        const setDeepValue = (obj, path, value) => {
                            let parts = path.split('.');
                            let current = obj;
                            for (let i = 0; i < parts.length - 1; i++) {
                                current = current[parts[i]];
                            }
                            if (append) {
                                current[parts[parts.length - 1]] = current[parts[parts.length - 1]] ?
                                    current[parts[parts.length - 1]] + '\n' + value :
                                    value;
                            } else {
                                current[parts[parts.length - 1]] = value;
                            }
                        };

                        if (index === 'post') {
                            const input = document.getElementById('post_thumbnail_input');
                            if (input) input.value = e.detail.url;
                        } else if (index === 'modal') {
                            if (field === 'tiny_editor') {
                                tinymce.get('editor-modal').insertContent(
                                    `<img loading="lazy" src="${e.detail.url}" alt="image" style="max-width:100%; height:auto;">`
                                );
                            } else {
                                setDeepValue(this.editingBlock.content, field, e.detail.url);
                            }
                        } else {
                            if (field === 'tiny_editor') {
                                tinymce.get(`editor-${index}`).insertContent(
                                    `<img loading="lazy" src="${e.detail.url}" alt="image" style="max-width:100%; height:auto;">`
                                );
                            } else {
                                const block = this.blocks[index];
                                if (block) {
                                    setDeepValue(block.content, field, e.detail.url);
                                }
                            }
                        }
                    });

                    // Initialize Editors for existing text blocks delay
                    setTimeout(() => {
                        this.blocks.forEach((block, index) => {
                            if (block.type === 'text') this.initEditor(index);
                        });
                    }, 500);
                },

                initEditor(index) {
                    if (typeof tinymce === 'undefined') return;

                    const selector = index === 'modal' ? '#editor-modal' : `#editor-${index}`;
                    const tinymceId = index === 'modal' ? 'editor-modal' : `editor-${index}`;

                    // Destroy existing instance if moving/re-rendering
                    if (tinymce.get(tinymceId)) {
                        tinymce.get(tinymceId).remove();
                    }

                    tinymce.init({
                        selector: selector,
                        height: 450,
                        menubar: true,
                        relative_urls: false,
                        remove_script_host: false,
                        plugins: [
                            'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                            'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                            'insertdatetime', 'media', 'table', 'code', 'help', 'wordcount',
                            'emoticons', 'accordion', 'lists'
                        ],
                        toolbar: 'undo redo | blocks fontfamily fontsize | ' +
                            'bold italic underline strikethrough forecolor backcolor | alignleft aligncenter ' +
                            'alignright alignjustify customMediaPicker | bullist numlist outdent indent | ' +
                            'image media link | table charmap emoticons | ' +
                            'removeformat fullscreen code | help',
                        font_family_formats: 'Montserrat=montserrat,sans-serif; Inter=inter,sans-serif; Arial=arial,helvetica,sans-serif; Courier New=courier new,courier,monospace; Tahoma=tahoma,arial,helvetica,sans-serif; Times New Roman=times new roman,times; Verdana=verdana,geneva; Georgia=georgia,times new roman,times,serif;',
                        content_css: [
                            'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600;700;800&display=swap'
                        ],
                        content_style: 'body { font-family:Inter,Montserrat,Helvetica,Arial,sans-serif; font-size:14px }',
                        setup: (editor) => {
                            // Add custom button for media picker
                            editor.ui.registry.addButton('customMediaPicker', {
                                icon: 'image',
                                tooltip: 'Chọn ảnh từ thư viện',
                                onAction: () => {
                                    // Set target for tinyMCE
                                    this.activePickerTarget = {
                                        index: index,
                                        field: 'tiny_editor', // Special field for tinyMCE
                                        append: false
                                    };
                                    window.dispatchEvent(new CustomEvent('open-media-picker', {
                                        detail: {
                                            eventName: 'on-post-builder-media-selected'
                                        }
                                    }));
                                }
                            });

                            editor.on('Change KeyUp', (e) => {
                                // Update Alpine model on change
                                if (index === 'modal') {
                                    this.editingBlock.content.body = editor.getContent();
                                } else {
                                    this.blocks[index].content.body = editor.getContent();
                                }
                            });
                        }
                    });
                },

                editBlock(index) {
                    const targetBlock = this.blocks[index];

                    // Khởi tạo block để chỉnh sửa
                    this.editingBlock = {
                        index: index,
                        type: targetBlock.type,
                        content: JSON.parse(JSON.stringify(targetBlock.content || {}))
                    };

                    // Đảm bảo các mảng dữ liệu luôn tồn tại để tránh lỗi .push()
                    if (this.editingBlock.type === 'globe' && !this.editingBlock.content.orbit_items) {
                        this.editingBlock.content.orbit_items = [];
                    }
                    if (this.editingBlock.type === 'header') {
                        if (!this.editingBlock.content.buttons) this.editingBlock.content.buttons = [];
                        if (!this.editingBlock.content.navsub_buttons) this.editingBlock.content.navsub_buttons = [];
                        if (!this.editingBlock.content.navsub_groups) this.editingBlock.content.navsub_groups = [];
                    }
                    if (this.editingBlock.type === 'pricing' && !this.editingBlock.content.plans) {
                        this.editingBlock.content.plans = [];
                    }
                    if (this.editingBlock.type === 'accordion' && !this.editingBlock.content.items) {
                        this.editingBlock.content.items = [];
                    }
                    if (this.editingBlock.type === 'marquee' && !this.editingBlock.content.items) {
                        this.editingBlock.content.items = [];
                    }
                    if (this.editingBlock.type === 'banner' && !this.editingBlock.content.items) {
                        this.editingBlock.content.items = [];
                    }
                    if (this.editingBlock.type === 'office_map' && !this.editingBlock.content.addresses) {
                        this.editingBlock.content.addresses = [];
                    }
                    if (this.editingBlock.type === 'office_map' && !this.editingBlock.content.socials) {
                        this.editingBlock.content.socials = {
                            facebook: '',
                            tiktok: '',
                            youtube: '',
                            zalo: ''
                        };
                    }

                    const modal = new bootstrap.Modal(document.getElementById('editBlockModal'));
                    modal.show();

                    // Initialize tinymce if text block
                    if (this.editingBlock.type === 'text') {
                        setTimeout(() => this.initEditor('modal'), 150);
                    }
                },

                updateBlockContent() {
                    const idx = this.editingBlock.index;
                    this.blocks[idx].content = JSON.parse(JSON.stringify(this.editingBlock.content));
                    const modal = bootstrap.Modal.getInstance(document.getElementById('editBlockModal'));
                    modal.hide();

                    // Cleanup TinyMCE if text block
                    if (this.editingBlock.type === 'text' && typeof tinymce !== 'undefined') {
                        tinymce.get('editor-modal').remove();
                    }
                    this.editingBlock = null;
                },

                getBlockIcon(type) {
                    const icons = {
                        'header': 'fas fa-heading',
                        'footer': 'fas fa-shoe-prints',
                        'hero_content': 'fas fa-id-card',
                        'text': 'fas fa-align-left',
                        'image': 'fas fa-image',
                        'video': 'fas fa-video',
                        'grid': 'fas fa-columns',
                        'slider': 'fas fa-images',
                        'cta': 'fas fa-mouse-pointer',
                        'marquee': 'fas fa-exchange-alt',
                        'accordion': 'fas fa-list-ul',
                        'pricing': 'fas fa-tags',
                        'testimonial': 'fas fa-quote-left',
                        'spacer': 'fas fa-arrows-alt-v',
                        'divider': 'fas fa-minus',
                        'globe': 'fas fa-globe-asia',
                        'banner': 'fas fa-flag',
                        'contact_form': 'fas fa-envelope-open-text',
                        'post_grid': 'fas fa-border-all',
                        'office_map': 'fas fa-map-marked-alt',
                        'course_info': 'fas fa-graduation-cap',
                        'job_detail': 'fas fa-file-contract',
                        'search_bar': 'fas fa-search'
                    };
                    return icons[type] || 'fas fa-cube';
                },

                getBlockName(type) {
                    const names = {
                        'header': 'Header Điều hướng',
                        'footer': 'Footer Chân trang',
                        'hero_content': 'Hero / Giới thiệu',
                        'text': 'Văn bản / Tiêu đề',
                        'image': 'Hình ảnh',
                        'video': 'Video',
                        'grid': 'Bố cục (Grid)',
                        'slider': 'Trình chiếu (Slider)',
                        'cta': 'Nút kêu gọi (CTA)',
                        'marquee': 'Giải băng chuyền',
                        'accordion': 'FAQ / Accordion',
                        'pricing': 'Bảng giá',
                        'testimonial': 'Khách hàng nói gì?',
                        'spacer': 'Khoảng cách',
                        'divider': 'Đường kẻ',
                        'globe': 'Địa cầu 3D',
                        'banner': 'Banner (Slider/Video)',
                        'contact_form': 'Mẫu liên hệ',
                        'post_grid': 'DS Bài viết / Danh mục',
                        'office_map': 'Hệ thống văn phòng (Bản đồ)',
                        'course_info': 'Thông tin Khoá học & Tour',
                        'job_detail': 'Chi tiết Tuyển dụng / Việc làm',
                        'search_bar': 'Thanh tìm kiếm (Tour/Job)'
                    };
                    return names[type] || type;
                },

                openMediaPicker(index, field, append = false) {
                    this.activePickerTarget = {
                        index,
                        field,
                        append
                    };
                    // Gọi sự kiện mở thẻ Media Picker Modal Component
                    window.dispatchEvent(new CustomEvent('open-media-picker', {
                        detail: {
                            eventName: 'on-post-builder-media-selected'
                        }
                    }));
                },

                addBlock(type) {
                    let defaultContent = {};
                    switch (type) {
                        case 'header':
                            defaultContent = {
                                logo: '',
                                logo_link: '/',
                                buttons: [],
                                navsub_buttons: [],
                                navsub_groups: [],
                                bg_color: '#ffffff',
                                text_color: '#000000',
                                font_family: 'inherit'
                            };
                            break;
                        case 'footer':
                            defaultContent = {
                                logo_url: '',
                                about_text: '',
                                copyright: '© 2024 KBTECH. All rights reserved.',
                                columns: [],
                                socials: [],
                                bg_color: '#2D3748',
                                text_color: '#ffffff'
                            };
                            break;
                        case 'hero_content':
                            defaultContent = {
                                title: 'VỀ CHÚNG TÔI',
                                body: 'Mô tả chi tiết nội dung giới thiệu...',
                                image: '',
                                image_style: 'rounded-4',
                                reverse_layout: false,
                                btn_label: 'Tìm hiểu thêm',
                                btn_link: '#',
                                btn_icon: '',
                                btn_bg_color: '#004a80',
                                btn_text_color: '#ffffff',
                                bg_color: '#ffffff',
                                text_color: '#000000'
                            };
                            break;
                        case 'text':
                            defaultContent = {
                                heading: '',
                                body: '',
                                show_toc: false,
                                toc_position: 'top',
                                is_article_layout: false,
                                related_category_id: ''
                            };
                            break;
                        case 'image':
                            defaultContent = {
                                url: '',
                                alt: ''
                            };
                            break;
                        case 'video':
                            defaultContent = {
                                url: ''
                            };
                            break;
                        case 'grid':
                            defaultContent = {
                                columns: 2
                            };
                            break;
                        case 'slider':
                            defaultContent = {
                                urls: ''
                            };
                            break;
                        case 'cta':
                            defaultContent = {
                                label: 'Click ngay',
                                link: '#'
                            };
                            break;
                        case 'marquee':
                            defaultContent = {
                                speed: 30,
                                reverse: false,
                                full_width: false,
                                image_height: 40,
                                items: []
                            };
                            break;
                        case 'accordion':
                            defaultContent = {
                                items: [{
                                    title: 'Câu hỏi 1?',
                                    content: 'Trả lời...'
                                }]
                            };
                            break;
                        case 'pricing':
                            defaultContent = {
                                plans: [{
                                    name: 'Cơ bản',
                                    price: '0đ',
                                    features: 'Tính năng 1\nTính năng 2',
                                    button_label: 'Chọn gói'
                                }]
                            };
                            break;
                        case 'testimonial':
                            defaultContent = {
                                quote: '',
                                author: '',
                                avatar: ''
                            };
                            break;
                        case 'spacer':
                            defaultContent = {
                                height: 40
                            };
                            break;
                        case 'divider':
                            defaultContent = {
                                style: 'solid',
                                thickness: 1,
                                color: '#e2e8f0'
                            };
                            break;
                        case 'globe':
                            defaultContent = {
                                center_image: '',
                                size: 300,
                                rotation_speed: 15,
                                bg_color: '#000000',
                                text_color: '#ffffff',
                                orbit_items: []
                            };
                            break;
                        case 'banner':
                            defaultContent = {
                                items: [{
                                    image: '',
                                    text: '',
                                    link_text: '',
                                    link_url: ''
                                }],
                                height: '400px'
                            };
                            break;
                        case 'contact_form':
                            defaultContent = {
                                title: 'LIÊN HỆ VỚI CHÚNG TÔI',
                                description: 'Chúng tôi sẽ phản hồi sớm nhất có thể.',
                                submit_label: 'Gửi yêu cầu ngay',
                                image: '',
                                bg_color: '#ffffff',
                                text_color: '#000000'
                            };
                            break;
                        case 'post_grid':
                            defaultContent = {
                                category_id: '',
                                items_per_page: 9,
                                text_color: '#004a80'
                            };
                            break;
                        case 'office_map':
                            defaultContent = {
                                title: '',
                                addresses: [{
                                    address: '',
                                    lat: '',
                                    lng: ''
                                }],
                                phone: '',
                                hotline: '',
                                representative: '',
                                website: '',
                                email: '',
                                socials: {
                                    facebook: '',
                                    tiktok: '',
                                    youtube: '',
                                    zalo: ''
                                }
                            };
                            break;
                        case 'course_info':
                            defaultContent = {
                                info_type: 'course',
                                tour_id: '',
                                title: '',
                                bg_color: '',
                                title_color: '',
                                meta_color: '',
                                meta_items: []
                            };
                            break;
                        case 'job_detail':
                            defaultContent = {
                                job_title: '',
                                header_bg_color: '#054c73',
                                apply_label: 'Ứng tuyển',
                                market: 'Trong nước',
                                location: 'Hà Tĩnh',
                                deadline: '',
                                salary: '',
                                job_description: '',
                                quantity: '01 người',
                                age: '18 - 45',
                                education: '',
                                skills: '',
                                detailed_requirements: [],
                                benefits: []
                            };
                            break;
                        case 'search_bar':
                            defaultContent = {
                                mode: 'tour',
                                job_title: 'TÌM KIẾM VIỆC LÀM TRONG NƯỚC - NGOÀI NƯỚC',
                                search_url: '/tours',
                                bg_color: '',
                                text_color: '#004a80',
                                tour_placeholder: 'Điểm đến',
                                tour_types: 'Tour Trọn Gói\nTour Ghép\nTour Riêng',
                                locations: 'Toàn quốc\nHà Nội\nHồ Chí Minh\nĐà Nẵng'
                            };
                            break;
                    }
                    this.blocks.push({
                        id: null,
                        uid: 'new_' + Date.now() + '_' + Math.floor(Math.random() * 1000),
                        type: type,
                        content: defaultContent
                    });

                    // If text block, init editor after DOM update
                    if (type === 'text') {
                        const newIndex = this.blocks.length - 1;
                        setTimeout(() => this.initEditor(newIndex), 150);
                    }

                    // Scroll to bottom
                    setTimeout(() => {
                        window.scrollTo({
                            top: document.body.scrollHeight,
                            behavior: 'smooth'
                        });
                    }, 100);
                },

                duplicateBlock(index) {
                    const blockToCopy = this.blocks[index];
                    const newBlock = {
                        id: null,
                        uid: 'new_' + Date.now() + '_' + Math.floor(Math.random() * 1000),
                        type: blockToCopy.type,
                        content: JSON.parse(JSON.stringify(blockToCopy.content || {}))
                    };

                    // Chèn block mới ngay bên dưới block gốc
                    this.blocks.splice(index + 1, 0, newBlock);

                    // Nếu là block văn bản, khởi tạo lại TinyMCE
                    if (newBlock.type === 'text') {
                        setTimeout(() => this.initEditor(index + 1), 150);
                    }
                },

                removeBlock(index) {
                    Swal.fire({
                        title: 'Xoá khối này?',
                        text: 'Dữ liệu trong khối nội dung này sẽ bị mất.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Xoá'
                    }).then(result => {
                        if (result.isConfirmed) {
                            if (this.blocks[index].type === 'text' && typeof tinymce !== 'undefined') {
                                tinymce.remove(`#editor-${index}`);
                            }
                            this.blocks.splice(index, 1);
                        }
                    });
                },

                async save() {
                    this.saving = true;
                    try {
                        const response = await fetch('{{ route('admin.posts.save-blocks', $post->id) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                blocks: this.blocks
                            })
                        });

                        const result = await response.json();
                        if (result.success) {
                            Toast.fire({
                                icon: 'success',
                                title: 'Đã lưu thiết kế thành công!'
                            });
                        }
                    } catch (error) {
                        console.error(error);
                        Toast.fire({
                            icon: 'error',
                            title: 'Có lỗi xảy ra khi lưu thiết kế.'
                        });
                    } finally {
                        this.saving = false;
                    }
                },

                async publishBlockSubmit() {
                    let srcSelect = document.getElementById('publishBlock-sourceSelect');
                    if (!srcSelect.value) return;

                    let sourceBlockIndex = srcSelect.value;
                    let sourceBlock = this.blocks[sourceBlockIndex];
                    if (!sourceBlock) return;

                    let checkedIds = Array.from(document.querySelectorAll('.publish-block-chk:checked')).map(c => c
                        .value);
                    if (!checkedIds.length) return;

                    let btn = document.getElementById('publishBlock-submitBtn');
                    btn.disabled = true;
                    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Đang xuất bản...';

                    try {
                        let response = await fetch('{{ route('admin.posts.publish-block', $post->id) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: JSON.stringify({
                                source_type: sourceBlock.type,
                                source_content: sourceBlock.content,
                                target_block_ids: checkedIds
                            })
                        });

                        let data = await response.json();
                        if (data.success) {
                            bootstrap.Modal.getInstance(document.getElementById('publishBlockModal')).hide();
                            Toast.fire({
                                icon: 'success',
                                title: 'Đã xuất bản thành công tới ' + data.updated + ' blocks!'
                            });
                        } else {
                            throw new Error('Lỗi xuất bản.');
                        }
                    } catch (error) {
                        console.error(error);
                        alert('Có lỗi xảy ra, vui lòng thử lại.');
                    } finally {
                        btn.disabled = false;
                        btn.innerHTML = '<i class="fas fa-paper-plane me-1"></i>Xuất bản ngay';
                    }
                }
            }
        }
    </script>
@endsection
