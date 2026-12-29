<?php if (session()->get('admin_login_token') && session()->get('admin_login_activity_id')): ?>
<script>
(function(){
    const token = <?= json_encode(\App\Controllers\Admin\ScreenTime::requestToken((string)session()->get('admin_login_token'))) ?>;
    const heartbeatUrl = <?= json_encode(site_url('admin/screenTime/heartbeat')) ?>;
    const closeUrl = <?= json_encode(site_url('admin/screenTime/close_screen')) ?>;
    const module = <?= json_encode(ucfirst(service('request')->getUri()->getSegments()[1] ?? 'Dashboard')) ?>;
    let screenId = 0;
    let pending = false;
    let pageLeft = false;
    let lastActivity = Date.now();
    const activity = () => { lastActivity = Date.now(); };
    ['mousemove','keydown','scroll','click','touchstart'].forEach(event =>
        document.addEventListener(event,activity,{passive:true})
    );
    function closeScreen(){
        if (!screenId) return;
        const data = new URLSearchParams({screen_id:String(screenId),screen_token:token});
        navigator.sendBeacon(closeUrl,data);
        screenId = 0;
    }
    async function heartbeat(){
        if (pageLeft || document.hidden || pending || Date.now()-lastActivity>180000) return;
        pending = true;
        try {
            const response = await fetch(heartbeatUrl,{
                method:'POST', credentials:'same-origin',
                body:new URLSearchParams({
                    screen_token:token,screen_id:String(screenId),module_name:module,
                    page_title:document.title,page_url:location.origin+location.pathname
                })
            });
            if (!response.ok || response.redirected) return;
            const result=await response.json();
            screenId=result.status?Number(result.screen_id)||0:0;
            if (pageLeft || document.hidden) closeScreen();
        } catch(error) {
            // A temporary connection failure is retried by the next heartbeat.
        } finally {
            pending=false;
        }
    }
    document.addEventListener('visibilitychange',function(){
        if (document.hidden) closeScreen();
        else { activity(); heartbeat(); }
    });
    window.addEventListener('pagehide',function(){pageLeft=true;closeScreen();});
    window.addEventListener('pageshow',function(){pageLeft=false;activity();heartbeat();});
    setInterval(function(){
        if (Date.now()-lastActivity>180000) closeScreen();
        else heartbeat();
    },10000);
    heartbeat();
})();
</script>
<?php endif; ?>