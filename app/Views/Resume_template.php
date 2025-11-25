<?php
<div><?= $data['phone'] ?></div>
<div><?= $data['github'] ?></div>
<div><?= $data['linkedin'] ?></div>
</div>
</div>


<div class="two-col">
<div class="left">
<div class="section">
<h3>Executive Summary</h3>
<p><?= nl2br($data['summary']) ?></p>
</div>


<div class="section">
<h3>Projects</h3>
<?php foreach($data['projects'] as $p): ?>
<div>
<strong><?= $p['title'] ?></strong>
<div><em><?= $p['duration'] ?> - <?= $p['impact'] ?></em></div>
<ul><?= nl2li($p['description']) ?></ul>
<?php if(!empty($p['link'])): ?>
<div>Link: <?= $p['link'] ?></div>
<?php endif; ?>
</div>
<?php endforeach; ?>
</div>
</div>


<div class="right">
<div class="section">
<h3><?= $data['skills_heading'] ?></h3>
<p><?= nl2br($data['skills_desc']) ?></p>
</div>


<div class="section">
<h3>Education</h3>
<?php foreach($data['education'] as $e): ?>
<div>
<strong><?= $e['college'] ?></strong>
<div><?= $e['course'] ?> — <?= $e['duration'] ?></div>
</div>
<?php endforeach; ?>
</div>
</div>
</div>


</body>
</html>