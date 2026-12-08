<?php $__env->startSection('title', 'Buat Resep — RacikUsaha'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .form-page-header { margin-bottom: 1.5rem; }
    .form-page-header .detail-back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--accent-orange);
        font-weight: 600;
        transition: all .2s;
    }
    .form-page-header .detail-back:hover {
        color: var(--accent-green);
        transform: translateX(-3px);
    }
    .form-card {
        border-radius: var(--radius-xl) !important;
        padding: clamp(1.5rem, 3vw, 2.5rem) !important;
    }
    .form-card hr { border-color: var(--line); opacity: .7; }
    .form-card h2 { font-family: 'Inter', sans-serif !important; font-weight: 700; color: var(--text-primary); }
    .live-cost-banner {
        padding: 14px 18px;
        border-radius: 16px;
        background: rgba(52, 211, 153, 0.08);
        border: 1px solid rgba(52, 211, 153, 0.22);
    }
    .photo-preview-img {
        max-height: 150px;
        border-radius: 14px;
        border: 1px solid var(--glass-border);
        object-fit: cover;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <div class="form-page-header fade-up">
        <a href="<?php echo e(route('recipes.index')); ?>" class="detail-back"><i class="bi bi-arrow-left me-1"></i> Kembali ke resep</a>
        <h1 class="h2 fw-bold mt-3" style="font-family: 'Inter', sans-serif">Buat resep baru</h1>
        <p style="color: var(--text-secondary)">Admin dapat membuat resep, memilih pemilik UMKM, dan menambahkan foto.</p>
    </div>

    <form method="POST" action="<?php echo e(route('admin.recipes.store')); ?>" enctype="multipart/form-data" class="card food-card form-card fade-up">
        <?php echo csrf_field(); ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Pemilik UMKM</label>
                <select name="umkm_profile_id" class="form-select" required>
                    <option value="">Pilih pemilik UMKM</option>
                    <?php $__currentLoopData = $profiles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $profile): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($profile->id); ?>" <?php if(old('umkm_profile_id') == $profile->id): echo 'selected'; endif; ?>><?php echo e($profile->business_name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Kategori</label>
                <select name="category_id" class="form-select" required>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($category->id); ?>"><?php echo e($category->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-8"><label class="form-label">Nama resep</label><input name="title" class="form-control" value="<?php echo e(old('title')); ?>" required></div>
            <div class="col-md-4">
                <label class="form-label">Foto</label>
                <input name="photo" id="photo-input" type="file" accept="image/*" class="form-control">
                <img id="photo-preview" src="" alt="Preview" class="photo-preview-img mt-2 d-none">
            </div>
            <div class="col-12"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="3"><?php echo e(old('description')); ?></textarea></div>
            <div class="col-md-4"><label class="form-label">Jumlah porsi</label><input name="portion" id="portion-input" type="number" min="1" value="<?php echo e(old('portion', 1)); ?>" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Waktu (menit)</label><input name="preparation_time" type="number" min="0" value="<?php echo e(old('preparation_time', 15)); ?>" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Status</label><select name="status" class="form-select"><option value="published">Diterbitkan</option><option value="pending">Menunggu Persetujuan</option><option value="rejected">Ditolak</option></select></div>
        </div>

        <hr>
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h2 class="h5 mb-0">Bahan baku</h2>
            <div class="live-cost-banner py-2 px-3 d-flex gap-3 align-items-center small">
                <span>Total: <strong id="live-total-cost" style="color:var(--accent-green)">Rp0</strong></span>
                <span>Per porsi: <strong id="live-portion-cost" style="color:var(--accent-amber)">Rp0</strong></span>
            </div>
        </div>

        <div id="ingredients">
            <div class="row g-2 mb-2 ingredient-row align-items-center">
                <div class="col-md-7">
                    <select name="ingredients[0][id]" class="form-select ingredient-select" required>
                        <?php $__currentLoopData = $ingredients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ingredient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($ingredient->id); ?>" data-price="<?php echo e((float) $ingredient->price_per_unit); ?>"><?php echo e($ingredient->name); ?> (<?php echo e($ingredient->unit); ?> — Rp<?php echo e(number_format($ingredient->price_per_unit, 0, ',', '.')); ?>)</option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <input name="ingredients[0][quantity]" type="number" step="0.001" min="0.001" placeholder="Jumlah" class="form-control ingredient-qty" required>
                </div>
                <div class="col-md-1 text-end">
                    <button type="button" class="btn btn-sm btn-soft w-100 remove-row" title="Hapus"><i class="bi bi-trash"></i></button>
                </div>
            </div>
        </div>
        <button type="button" class="btn btn-soft btn-sm align-self-start mt-1" onclick="addIngredient()"><i class="bi bi-plus-lg me-1"></i>Tambah bahan</button>

        <hr>
        <h2 class="h5 mb-3">Langkah memasak</h2>
        <div id="steps">
            <div class="d-flex gap-2 mb-2 step-row">
                <textarea name="steps[]" class="form-control" placeholder="Langkah pertama" required></textarea>
                <button type="button" class="btn btn-sm btn-soft remove-step" title="Hapus"><i class="bi bi-trash"></i></button>
            </div>
        </div>
        <button type="button" class="btn btn-soft btn-sm align-self-start mt-1" onclick="addStep()"><i class="bi bi-plus-lg me-1"></i>Tambah langkah</button>
        <button class="btn btn-brand mt-4 py-2" type="submit">Simpan resep <i class="bi bi-check-lg ms-1"></i></button>
    </form>

    <script>
        let ingredientNumber = 1;
        const formatRp = (n) => 'Rp' + Math.round(n).toLocaleString('id-ID');

        function recalcCost() {
            let total = 0;
            document.querySelectorAll('#ingredients .ingredient-row').forEach((row) => {
                const select = row.querySelector('.ingredient-select');
                const qty = parseFloat(row.querySelector('.ingredient-qty')?.value || '0');
                const price = parseFloat(select?.selectedOptions[0]?.dataset.price || '0');
                if (qty > 0 && price >= 0) total += qty * price;
            });
            const portions = Math.max(1, parseInt(document.getElementById('portion-input')?.value || '1', 10));
            document.getElementById('live-total-cost').textContent = formatRp(total);
            document.getElementById('live-portion-cost').textContent = formatRp(total / portions);
        }

        function addIngredient() {
            const row = document.querySelector('#ingredients .ingredient-row').cloneNode(true);
            row.querySelectorAll('select,input').forEach((el) => {
                el.name = el.name.replace(/\[\d+\]/, '[' + ingredientNumber + ']');
                if (el.tagName === 'INPUT') el.value = '';
                if (el.tagName === 'SELECT') el.selectedIndex = 0;
            });
            document.getElementById('ingredients').appendChild(row);
            ingredientNumber++;
            recalcCost();
        }

        function addStep() {
            const wrap = document.createElement('div');
            wrap.className = 'd-flex gap-2 mb-2 step-row';
            wrap.innerHTML = `<textarea name="steps[]" class="form-control" placeholder="Langkah berikutnya" required></textarea><button type="button" class="btn btn-sm btn-soft remove-step" title="Hapus"><i class="bi bi-trash"></i></button>`;
            document.getElementById('steps').appendChild(wrap);
        }

        document.addEventListener('click', (e) => {
            const rmIng = e.target.closest('.remove-row');
            if (rmIng && document.querySelectorAll('#ingredients .ingredient-row').length > 1) {
                rmIng.closest('.ingredient-row').remove();
                recalcCost();
            }
            const rmStep = e.target.closest('.remove-step');
            if (rmStep && document.querySelectorAll('#steps .step-row').length > 1) {
                rmStep.closest('.step-row').remove();
            }
        });

        document.addEventListener('input', (e) => {
            if (e.target.matches('.ingredient-qty, .ingredient-select, #portion-input')) recalcCost();
        });
        document.addEventListener('change', (e) => {
            if (e.target.matches('.ingredient-select')) recalcCost();
        });

        document.getElementById('photo-input')?.addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            const img = document.getElementById('photo-preview');
            if (file && img) {
                img.src = URL.createObjectURL(file);
                img.classList.remove('d-none');
            }
        });

        recalcCost();
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Laravel\CBT\kulinerhub\tugas_CBT\resources\views\admin\recipes\create.blade.php ENDPATH**/ ?>