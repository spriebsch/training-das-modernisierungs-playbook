<form class="filters" method="get">
    <label>Tierart
        <select name="art"><option value="">Alle Arten</option><?= $this->options($species, $selected) ?></select>
    </label>
    <label>Rufname oder Fundort <input name="suche" value="<?= $this->escape($search) ?>"></label>
    <button>Bestand filtern</button>
</form>
<p><?= count($rows) ?> Tiere im Bestand</p>
<section><table>
<thead><tr><th>Fall</th><th>Tier</th><th>Fundort</th><th>Aufnahme</th><th>Gehege</th><th>Status</th></tr></thead>
<tbody>
<?php foreach ($rows as $animal): ?>
<tr>
    <td>#<?= sprintf('%03d', $animal['id']) ?></td>
    <td><strong><?= $this->escape($animal['name']) ?></strong><small><?= $this->escape($animal['label']) ?></small></td>
    <td><?= $this->escape($animal['origin']) ?><small><?= $this->escape($animal['reason']) ?></small></td>
    <td><?= $this->date($animal['arrived']) ?><small><?= $animal['days'] ?> Tage</small></td>
    <td><?= $this->escape($animal['title']) ?></td>
    <td><?= $states[$animal['state']] ?>
        <?php if ($animal['hold_until']): ?><small>Frühestens <?= $this->date($animal['hold_until']) ?></small><?php endif ?>
    </td>
</tr>
<?php endforeach ?>
</tbody></table></section>
