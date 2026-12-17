<section><table>
<thead><tr><th>Gehege</th><th>Belegt</th><th>Frei</th><th>Tiere</th></tr></thead>
<tbody>
<?php foreach ($pens as $pen): ?>
<tr>
    <td><?= $this->escape($pen['title']) ?></td>
    <td><?= $pen['occupied'] ?> von <?= $pen['capacity'] ?>
        <meter value="<?= $pen['occupied'] ?>" max="<?= $pen['capacity'] ?>"></meter></td>
    <td><?= $pen['closed'] ? 'Gesperrt' : $pen['free'] ?></td>
    <td><?= $this->escape(implode(', ', $residents[$pen['id']] ?? [])) ?></td>
</tr>
<?php endforeach ?>
</tbody></table></section>
<h2>Letzte Verlegungen im aktuellen Bestand</h2>
<section><table>
<thead><tr><th>Datum</th><th>Tier</th><th>Von</th><th>Nach</th><th>Anlass</th></tr></thead>
<tbody>
<?php foreach ($moves as $move): ?>
<tr>
    <td><?= $this->date($move['stamp']) ?></td>
    <td><?= $this->escape($move['name']) ?></td>
    <td><?= $this->escape($move['source']) ?></td>
    <td><?= $this->escape($move['target']) ?></td>
    <td><?= $move['memo'] ?></td>
</tr>
<?php endforeach ?>
</tbody></table></section>
