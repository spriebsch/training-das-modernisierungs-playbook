<form class="filters" method="get">
    <label>Von <input type="date" name="von" value="<?= $this->escape($from) ?>"></label>
    <label>Bis <input type="date" name="bis" value="<?= $this->escape($to) ?>"></label>
    <label>Tierart <select name="art"><option value="">Alle Arten</option><?= $this->options($species, $selected) ?></select></label>
    <button>Auswerten</button>
</form>
<h2><?= count($rows) ?> Auswilderungen im Zeitraum</h2>
<section><table>
<thead><tr><th>Tierart</th><th>Anzahl</th><th>Ø Pflegetage</th></tr></thead>
<tbody>
<?php foreach ($summary as $label => $group): ?>
<tr><td><?= $this->escape($label) ?></td><td><?= $group['count'] ?></td><td><?= number_format($group['average'], 1, ',', '.') ?></td></tr>
<?php endforeach ?>
</tbody></table></section>
<h2>Freilassungen</h2>
<section><table>
<thead><tr><th>Datum</th><th>Fall</th><th>Tierart</th><th>Freilassungsort</th><th>Pflegetage</th></tr></thead>
<tbody>
<?php foreach ($rows as $row): ?>
<tr>
    <td><?= $this->date($row['departed']) ?></td>
    <td>#<?= $row['id'] ?> · <?= $this->escape($row['name']) ?></td>
    <td><?= $this->escape($row['label']) ?></td>
    <td><?= $this->escape($row['destination']) ?></td>
    <td><?= $row['days'] ?></td>
</tr>
<?php endforeach ?>
</tbody></table></section>
