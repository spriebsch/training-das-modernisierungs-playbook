<form method="post">
    <input type="hidden" name="token" value="<?= $token ?>">
    <p>Die Freilassung wird für den <?= $this->date($today) ?> eingetragen. Der Gehegeplatz wird sofort frei.</p>
    <label>Tier
        <select required name="animal"><option value="">Bitte wählen</option><?= $this->options($animals, $values['animal'] ?? '') ?></select>
    </label>
    <label>Freilassungsort <input required name="place" value="<?= $this->escape($values['place'] ?? '') ?>"></label>
    <label><input type="checkbox" name="clearance" value="1"> Schriftlich vorliegende tierärztliche Freigabe nachtragen</label>
    <button>Auswilderung dokumentieren</button>
</form>
