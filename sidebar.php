<?php if (session_status() == PHP_SESSION_NONE) session_start(); ?>
<style>
/* Sidebar styles */
#sidewrap { position:fixed; left:0; top:0; bottom:0; width:60px; background:#06283D; color:#fff; transition:width .25s; overflow:hidden; z-index:1000;}
#sidewrap:hover { width:220px; }
#sidewrap ul { list-style:none; padding:0; margin:0; }
#sidewrap li { padding:14px 10px; border-bottom:1px solid rgba(255,255,255,0.03); cursor:pointer; }
#sidewrap li:hover { background:rgba(255,255,255,0.03); }
#sidewrap a { color:#fff; text-decoration:none; display:flex; align-items:center; gap:10px; }
#sidewrap .icon { width:28px; height:28px; background:#0B7A75; border-radius:6px; display:inline-block; text-align:center; line-height:28px; }
#sidewrap .label { white-space:nowrap; opacity:0; transition:opacity .2s; }
#sidewrap:hover .label { opacity:1; }
.body-with-sidebar { margin-left:60px; transition:margin-left .25s; }
#sidewrap:hover ~ .body-with-sidebar { margin-left:220px; }
</style>
<div id="sidewrap" title="Navigation (hover to expand)">
  <ul>
    <li><a href="dashboard.php"><span class="icon">🏠</span><span class="label">Dashboard</span></a></li>
    <li><a href="rescue_request.php"><span class="icon">🚑</span><span class="label">Request Rescue</span></a></li>
    <li><a href="pay_deposit.php"><span class="icon">💳</span><span class="label">Pay Deposit</span></a></li>
    <li><a href="profile.php"><span class="icon">👤</span><span class="label">Profile</span></a></li>
    <li><a href="admin/index.php"><span class="icon">🔧</span><span class="label">Admin Panel</span></a></li>
    <li><a href="signup.php"><span class="icon">✍️</span><span class="label">Sign Up</span></a></li>
    <li><a href="login.php"><span class="icon">🔑</span><span class="label">Login</span></a></li>
  </ul>
</div>
<script>
// inactivity auto-logout: redirect to login.php after 15 seconds of no mouse/keyboard activity
(function(){
  var timeout = 15000; // 15 seconds
  var timer;
  function resetTimer(){ clearTimeout(timer); timer = setTimeout(logout, timeout); }
  function logout(){ window.location.href = 'login.php'; }
  ['mousemove','keydown','mousedown','touchstart'].forEach(function(evt){ document.addEventListener(evt, resetTimer, true); });
  resetTimer();
  // if user hovers over sidebar, pause the timer
  var side = document.getElementById('sidewrap');
  side.addEventListener('mouseenter', function(){ clearTimeout(timer); });
  side.addEventListener('mouseleave', resetTimer);
})();
</script>
