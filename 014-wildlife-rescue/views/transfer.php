<form method="post">
    <input type="hidden" name="token" value="<?= $token ?>">
    <label>Tier
        <select required name="animal"><option value="">Bitte wählen</option><?= $this->options($animals, $values['animal'] ?? '') ?></select>
    </label>
    <label>Zielgehege
        <select required name="pen"><option value="">Bitte wählen</option><?= $this->options($pens, $values['pen'] ?? '') ?></select>
    </label>
    <label>Anlass <input required name="note" value="<?= $this->escape($values['note'] ?? '') ?>"></label>
    <button>Verlegung eintragen</button>
</form>
