<?php $entity = $certificate ?? []; ?>
<div class="section-title">
    <div>
        <h2 style="margin:0; font-size:1.6rem;"><?= e($certificate ? 'Editar certidao' : 'Nova certidao') ?></h2>
        <div class="subtitle">Cadastro principal com upload protegido, status automatico e trilha historica.</div>
    </div>
    <a class="btn btn-secondary" href="<?= e(app_url('/certificates')) ?>">Voltar</a>
</div>
<div class="card">
    <div class="card-body">
        <form method="post" enctype="multipart/form-data" action="<?= e(app_url($certificate ? '/certificates/update/' . $certificate['id'] : '/certificates/store')) ?>">
            <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
            <div class="form-grid">
                <div class="form-group">
                    <label class="label">Empresa</label>
                    <?php $companyId = old('company_id', $entity['company_id'] ?? ''); ?>
                    <select class="select" name="company_id" required>
                        <option value="">Selecione</option>
                        <?php foreach ($companies as $company): ?>
                            <option value="<?= e((string) $company['id']) ?>" <?= (string) $companyId === (string) $company['id'] ? 'selected' : '' ?>><?= e($company['trade_name'] ?: $company['legal_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="label">Tipo de certidao</label>
                    <?php $typeId = old('certificate_type_id', $entity['certificate_type_id'] ?? ''); ?>
                    <select class="select" name="certificate_type_id" required>
                        <option value="">Selecione</option>
                        <?php foreach ($types as $type): ?>
                            <option value="<?= e((string) $type['id']) ?>" <?= (string) $typeId === (string) $type['id'] ? 'selected' : '' ?>><?= e($type['name']) ?> - <?= e($type['issuing_body']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="label">Numero</label>
                    <input class="input" name="number" value="<?= e(old('number', $entity['number'] ?? '')) ?>" required>
                </div>
                <div class="form-group">
                    <label class="label">Responsavel</label>
                    <input class="input" name="responsible_name" value="<?= e(old('responsible_name', $entity['responsible_name'] ?? '')) ?>" required>
                </div>
                <div class="form-group">
                    <label class="label">Data de emissao</label>
                    <input class="input" type="date" name="issue_date" value="<?= e(old('issue_date', $entity['issue_date'] ?? '')) ?>" required>
                </div>
                <div class="form-group">
                    <label class="label">Data de vencimento</label>
                    <input class="input" type="date" name="expiry_date" value="<?= e(old('expiry_date', $entity['expiry_date'] ?? '')) ?>" required>
                </div>
                <div class="form-group full">
                    <label class="label">Observacoes</label>
                    <textarea class="textarea" name="notes"><?= e(old('notes', $entity['notes'] ?? '')) ?></textarea>
                </div>
                <div class="form-group full">
                    <label class="label">Arquivo PDF, JPG ou PNG</label>
                    <input class="input" type="file" name="document_file" accept=".pdf,.jpg,.jpeg,.png">
                    <?php if (!empty($entity['file_name'])): ?>
                        <div class="text-sm text-muted">Arquivo atual: <?= e($entity['file_name']) ?></div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="toolbar mt-6">
                <button class="btn btn-primary" type="submit">Salvar certidao</button>
                <a class="btn btn-secondary" href="<?= e(app_url('/certificates')) ?>">Cancelar</a>
            </div>
        </form>
    </div>
</div>
