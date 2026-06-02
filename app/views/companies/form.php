<?php $entity = $company ?? []; ?>
<div class="section-title">
    <div>
        <h2 style="margin:0; font-size:1.6rem;"><?= e($company ? 'Editar empresa' : 'Nova empresa') ?></h2>
        <div class="subtitle">Base mestra das empresas com dados auditaveis.</div>
    </div>
    <a class="btn btn-secondary" href="<?= e(app_url('/companies')) ?>">Voltar</a>
</div>
<div class="card">
    <div class="card-body">
        <form method="post" action="<?= e(app_url($company ? '/companies/update/' . $company['id'] : '/companies/store')) ?>">
            <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
            <div class="form-grid">
                <div class="form-group full">
                    <label class="label">Razao social</label>
                    <input class="input" name="legal_name" value="<?= e(old('legal_name', $entity['legal_name'] ?? '')) ?>" required>
                </div>
                <div class="form-group">
                    <label class="label">Nome fantasia</label>
                    <input class="input" name="trade_name" value="<?= e(old('trade_name', $entity['trade_name'] ?? '')) ?>" required>
                </div>
                <div class="form-group">
                    <label class="label">CNPJ</label>
                    <input class="input" name="cnpj" value="<?= e(old('cnpj', $entity['cnpj'] ?? '')) ?>" required>
                </div>
                <div class="form-group">
                    <label class="label">Responsavel</label>
                    <input class="input" name="responsible_name" value="<?= e(old('responsible_name', $entity['responsible_name'] ?? '')) ?>" required>
                </div>
                <div class="form-group">
                    <label class="label">E-mail</label>
                    <input class="input" type="email" name="email" value="<?= e(old('email', $entity['email'] ?? '')) ?>" required>
                </div>
                <div class="form-group">
                    <label class="label">Telefone</label>
                    <input class="input" name="phone" value="<?= e(old('phone', $entity['phone'] ?? '')) ?>" required>
                </div>
                <div class="form-group">
                    <label class="label">Status</label>
                    <?php $status = old('status', $entity['status'] ?? 'Ativa'); ?>
                    <select class="select" name="status">
                        <option value="Ativa" <?= $status === 'Ativa' ? 'selected' : '' ?>>Ativa</option>
                        <option value="Inativa" <?= $status === 'Inativa' ? 'selected' : '' ?>>Inativa</option>
                    </select>
                </div>
            </div>
            <div class="toolbar mt-6">
                <button class="btn btn-primary" type="submit">Salvar empresa</button>
                <a class="btn btn-secondary" href="<?= e(app_url('/companies')) ?>">Cancelar</a>
            </div>
        </form>
    </div>
</div>
