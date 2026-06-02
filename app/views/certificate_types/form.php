<?php $entity = $type ?? []; ?>
<div class="section-title">
    <div>
        <h2 style="margin:0; font-size:1.6rem;"><?= e($type ? 'Editar tipo de certidao' : 'Novo tipo de certidao') ?></h2>
        <div class="subtitle">Cadastre regras de vencimento, obrigatoriedade e alerta preventivo.</div>
    </div>
    <a class="btn btn-secondary" href="<?= e(app_url('/certificate-types')) ?>">Voltar</a>
</div>
<div class="card">
    <div class="card-body">
        <form method="post" action="<?= e(app_url($type ? '/certificate-types/update/' . $type['id'] : '/certificate-types/store')) ?>">
            <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
            <div class="form-grid">
                <div class="form-group">
                    <label class="label">Nome da certidao</label>
                    <input class="input" name="name" value="<?= e(old('name', $entity['name'] ?? '')) ?>" required>
                </div>
                <div class="form-group">
                    <label class="label">Orgao emissor</label>
                    <input class="input" name="issuing_body" value="<?= e(old('issuing_body', $entity['issuing_body'] ?? '')) ?>" required>
                </div>
                <div class="form-group full">
                    <label class="label">Descricao</label>
                    <textarea class="textarea" name="description" required><?= e(old('description', $entity['description'] ?? '')) ?></textarea>
                </div>
                <div class="form-group">
                    <label class="label">Periodicidade em dias</label>
                    <input class="input" type="number" name="periodicity_days" value="<?= e(old('periodicity_days', $entity['periodicity_days'] ?? '')) ?>" placeholder="Ex.: 30, 90, 365">
                </div>
                <div class="form-group">
                    <label class="label">Dias para alerta</label>
                    <input class="input" type="number" name="alert_days" value="<?= e(old('alert_days', $entity['alert_days'] ?? Config::get('DEFAULT_ALERT_DAYS', 15))) ?>" required>
                </div>
                <div class="form-group">
                    <label class="label">Obrigatoriedade</label>
                    <?php $required = (string) old('is_required', (string) ($entity['is_required'] ?? '1')); ?>
                    <select class="select" name="is_required">
                        <option value="1" <?= $required === '1' ? 'selected' : '' ?>>Obrigatoria</option>
                        <option value="0" <?= $required === '0' ? 'selected' : '' ?>>Opcional</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="label">Status</label>
                    <?php $active = (string) old('is_active', (string) ($entity['is_active'] ?? '1')); ?>
                    <select class="select" name="is_active">
                        <option value="1" <?= $active === '1' ? 'selected' : '' ?>>Ativo</option>
                        <option value="0" <?= $active === '0' ? 'selected' : '' ?>>Inativo</option>
                    </select>
                </div>
            </div>
            <div class="toolbar mt-6">
                <button class="btn btn-primary" type="submit">Salvar tipo</button>
                <a class="btn btn-secondary" href="<?= e(app_url('/certificate-types')) ?>">Cancelar</a>
            </div>
        </form>
    </div>
</div>
