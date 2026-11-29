<?php

/** @var string|null $message */
/** @var \Framework\Support\LinkGenerator $link */
/** @var array<string, string> $formValues */
?>
<main class="page-content narrow-content">
    <h1>Registrácia</h1>
    <?php if ($message !== null): ?><p class="form-error"><?= e($message) ?></p><?php endif; ?>
    <form class="service-form" method="post" action="<?= e($link->url('auth.register')) ?>">
        <label for="role">Typ účtu</label>
        <select id="role" name="role" required>
            <option value="customer" <?= $formValues['role'] === 'customer' ? 'selected' : '' ?>>Zákazník</option>
            <option value="provider" <?= $formValues['role'] === 'provider' ? 'selected' : '' ?>>Poskytovateľ služieb</option>
        </select>

        <label for="username">Používateľské meno alebo e-mail</label>
        <input name="username" type="text" id="username" maxlength="190" autocomplete="username"
               value="<?= e($formValues['username']) ?>" required>

        <label for="password">Heslo (aspoň 8 znakov)</label>
        <input name="password" type="password" id="password" minlength="8" autocomplete="new-password" required>

        <label for="password-confirm">Potvrdenie hesla</label>
        <input name="password_confirm" type="password" id="password-confirm" minlength="8"
               autocomplete="new-password" required>

        <fieldset id="provider-fields" <?= $formValues['role'] === 'provider' ? '' : 'hidden' ?>>
            <legend>Profil poskytovateľa (povinné pre poskytovateľa)</legend>
            <label for="provider-name">Názov firmy alebo poskytovateľa</label>
            <input name="provider_name" type="text" id="provider-name" maxlength="150"
                   value="<?= e($formValues['provider_name']) ?>" data-provider-required>
            <label for="address">Adresa</label>
            <input name="address" type="text" id="address" maxlength="255"
                   value="<?= e($formValues['address']) ?>" data-provider-required>
            <label for="city">Mesto</label>
            <input name="city" type="text" id="city" maxlength="100"
                   value="<?= e($formValues['city']) ?>" data-provider-required>
            <label for="description">Opis</label>
            <textarea name="description" id="description" rows="4"><?= e($formValues['description']) ?></textarea>
        </fieldset>
        <button class="button-dark" type="submit" name="submit" value="1">Vytvoriť účet</button>
    </form>
</main>
