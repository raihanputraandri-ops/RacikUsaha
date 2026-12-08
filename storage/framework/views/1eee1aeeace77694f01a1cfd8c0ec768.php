<?php $__env->startSection('title', 'Edit Resep — RacikUsaha'); ?>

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
    .current-photo {
        border-radius: var(--radius-sm);
        border: 1px solid var(--glass-border);
        box-shadow: 0 8px 24px rgba(0,0,0,.3);
    }
    .live-cost-banner {
        padding: 14px 18px;
        border-radius: 16px;
        background: rgba(52, 211, 153, 0.08);
        border: 1px solid rgba(52, 211, 153, 0.22);
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <div class="form-page-header fade-up">
        <a href="<?php echo e(route('recipes.index')); ?>" class="detail-back">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar resep
        </a>
        <h1 class="h2 fw-bold mt-3" style="font-family: 'Inter', sans-serif">Edit resep</h1>
        <p style="color: var(--text-secondary)">Admin dapat memperbaiki isi resep, status pemeriksaan, dan menambahkan foto baru.</p>
    </div>

    <form method="POST" action="<?php echo e(route('admin.recipes.update', $recipe)); ?>" enctype="multipart/form-data" class="card food-card form-card fade-up">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label" for="title">Nama resep</label>
                <input id="title" name="title" class="form-control" value="<?php echo e(old('title', $recipe->title)); ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="business_name">Nama UMKM</label>
                <input id="business_name" name="business_name" class="form-control" value="<?php echo e(old('business_name', $recipe->business_name ?: $recipe->umkmProfile->business_name)); ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="category_id">Kategori</label>
                <select id="category_id" name="category_id" class="form-select" required>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($category->id); ?>" <?php if(old('category_id', $recipe->category_id) == $category->id): echo 'selected'; endif; ?>><?php echo e($category->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label" for="description">Deskripsi</label>
                <textarea id="description" name="description" class="form-control" rows="3"><?php echo e(old('description', $recipe->description)); ?></textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="portion">Jumlah porsi</label>
                <input id="portion" name="portion" type="number" min="1" value="<?php echo e(old('portion', $recipe->portion)); ?>" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="preparation_time">Waktu (menit)</label>
                <input id="preparation_time" name="preparation_time" type="number" min="0" value="<?php echo e(old('preparation_time', $recipe->preparation_time)); ?>" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="status">Status resep</label>
                <select id="status" name="status" class="form-select" required>
                    <?php $__currentLoopData = ['pending' => 'Menunggu Persetujuan', 'published' => 'Diterbitkan', 'rejected' => 'Ditolak']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($value); ?>" <?php if(old('status', $recipe->status) === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="photo">Tambahkan foto baru</label>
                <input id="photo" name="photo" type="file" accept="image/*" class="form-control">
                <div class="form-text" style="color: var(--text-muted)">Maksimal 3 MB. Foto baru akan menjadi foto utama.</div>
            </div>
            <div class="col-md-6 d-flex align-items-end gap-2">
                <?php ($currentImage = $recipe->images->sortByDesc('is_primary')->first()?->image_path); ?>
                <?php if($currentImage): ?>
                    <?php ($currentImageUrl = filter_var($currentImage, FILTER_VALIDATE_URL) ? $currentImage : asset('storage/' . $currentImage)); ?>
                    <img id="photo-preview" src="<?php echo e($currentImageUrl); ?>" alt="Foto <?php echo e($recipe->title); ?>" class="current-photo" style="width: 160px; height: 100px; object-fit: cover">
                <?php else: ?>
                    <img id="photo-preview" src="" alt="Preview" class="current-photo d-none" style="width: 160px; height: 100px; object-fit: cover">
                    <span id="no-photo-label" class="small" style="color: var(--text-muted)">Belum ada foto.</span>
                <?php endif; ?>
            </div>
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
            <?php $__currentLoopData = $recipe->ingredients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $number => $recipeIngredient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="row g-2 mb-2 ingredient-row align-items-center">
                    <div class="col-md-7">
                        <select name="ingredients[<?php echo e($number); ?>][id]" class="form-select ingredient-select" required>
                            <?php $__currentLoopData = $ingredients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ingredient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($ingredient->id); ?>" data-price="<?php echo e((float) $ingredient->price_per_unit); ?>" <?php if($recipeIngredient->id == $ingredient->id): echo 'selected'; endif; ?>><?php echo e($ingredient->name); ?> (<?php echo e($ingredient->unit); ?> — Rp<?php echo e(number_format($ingredient->price_per_unit, 0, ',', '.')); ?>)</option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <input name="ingredients[<?php echo e($number); ?>][quantity]" type="number" step="0.001" min="0.001" value="<?php echo e($recipeIngredient->pivot->quantity); ?>" class="form-control ingredient-qty" required>
                    </div>
                    <div class="col-md-1 text-end">
                        <button type="button" class="btn btn-sm btn-soft w-100 remove-row" title="Hapus"><i class="bi bi-trash"></i></button>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <button type="button" class="btn btn-soft btn-sm align-self-start mt-1" onclick="addIngredient()"><i class="bi bi-plus-lg me-1"></i>Tambah bahan</button>

        <hr>
        <h2 class="h5 mb-3">Langkah memasak</h2>
        <div id="steps">
            <?php $__currentLoopData = $recipe->steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="d-flex gap-2 mb-2 step-row">
                    <textarea name="steps[]" class="form-control" placeholder="Langkah memasak" required><?php echo e($step->instruction); ?></textarea>
                    <button type="button" class="btn btn-sm btn-soft remove-step" title="Hapus"><i class="bi bi-trash"></i></button>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <button type="button" class="btn btn-soft btn-sm align-self-start mt-1" onclick="addStep()"><i class="bi bi-plus-lg me-1"></i>Tambah langkah</button>
        <button class="btn btn-brand mt-4 py-2" type="submit">Simpan perubahan <i class="bi bi-check-lg ms-1"></i></button>
    </form>

    <script>
        let ingredientNumber = <?php echo e($recipe->ingredients->count()); ?>;
        const formatRp = (n) => 'Rp' + Math.round(n).toLocaleString('id-ID');

        function recalcCost() {
            let total = 0;
            document.querySelectorAll('#ingredients .ingredient-row').forEach((row) => {
                const select = row.querySelector('.ingredient-select');
                const qty = parseFloat(row.querySelector('.ingredient-qty')?.value || '0');
                const price = parseFloat(select?.selectedOptions[0]?.dataset.price || '0');
                if (qty > 0 && price >= 0) total += qty * price;
            });
            const portions = Math.max(1, parseInt(document.getElementById('portion')?.value || '1', 10));
            document.getElementById('live-total-cost').textContent = formatRp(total);
            document.getElementById('live-portion-cost').textContent = formatRp(total / portions);
        }

        function addIngredient() {
            const firstRow = document.querySelector('#ingredients .ingredient-row');
            const row = firstRow.cloneNode(true);
            row.querySelectorAll('select, input').forEach((element) => {
                element.name = element.name.replace(/\[\d+\]/, `[${ingredientNumber}]`);
                if (element.tagName === 'INPUT') element.value = '';
                if (element.tagName === 'SELECT') element.selectedIndex = 0;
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
            if (e.target.matches('.ingredient-qty, .ingredient-select, #portion')) recalcCost();
        });
        document.addEventListener('change', (e) => {
            if (e.target.matches('.ingredient-select')) recalcCost();
        });

        document.getElementById('photo')?.addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            const img = document.getElementById('photo-preview');
            const label = document.getElementById('no-photo-label');
            if (file && img) {
                img.src = URL.createObjectURL(file);
                img.classList.remove('d-none');
                if (label) label.classList.add('d-none');
            }
        });

        recalcCost();
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Laravel\CBT\kulinerhub\tugas_CBT\resources\views\admin\recipes\edit.blade.php ENDPATH**/ ?>