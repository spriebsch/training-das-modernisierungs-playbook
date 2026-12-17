<form method="post">
    <input type="hidden" name="token" value="<?= $token ?>">
    <label>Rufname <input required name="name" value="<?= $this->escape($values['name'] ?? '') ?>"></label>
    <label>Tierart
        <select required name="species"><option value="">Bitte wählen</option><?= $this->options($species, $values['species'] ?? '') ?></select>
    </label>
    <label>Fundort <input required name="place" value="<?= $this->escape($values['place'] ?? '') ?>"></label>
    <label>Aufnahmegrund <input required name="reason" value="<?= $this->escape($values['reason'] ?? '') ?>"></label>
    <label>Gehege
        <select required name="pen"><?= $this->options($pens, $values['pen'] ?? 1) ?></select>
    </label>
    <button>Aufnahme eintragen</button>
</form>
