{literal}
<style>
  #pwgb fieldset { margin: 0 0 20px 0; padding: 12px 16px; }
  #pwgb legend { font-weight: bold; }
  #pwgb .pwgb-btns button { margin: 0 8px 8px 0; padding: 8px 14px; cursor: pointer; }
  #pwgb .pwgb-bar { height: 18px; border: 1px solid rgba(128,128,128,.5); border-radius: 4px; overflow: hidden; margin: 10px 0 6px 0; }
  #pwgb .pwgb-bar div { height: 100%; width: 0; background: #ff7700; transition: width .3s; }
  #pwgb pre { max-height: 160px; overflow: auto; font-size: 12px; margin: 8px 0 0 0; white-space: pre-wrap; }
  #pwgb table.pwgb-tbl { border-collapse: collapse; width: 100%; }
  #pwgb table.pwgb-tbl td, #pwgb table.pwgb-tbl th { padding: 6px 8px; border-bottom: 1px solid rgba(128,128,128,.3); text-align: left; vertical-align: top; }
  #pwgb .pwgb-files a { display: inline-block; margin: 0 10px 2px 0; }
  #pwgb .pwgb-note { opacity: .75; font-size: 12px; }
  #pwgb .pwgb-err { color: #c00; font-weight: bold; }
  #pwgb label { display: block; margin: 4px 0; }
  #pwgb input[type=number] { width: 80px; }
  #pwgb input[type=text].wide { width: 95%; }
</style>
{/literal}

<div class="titrePage">
  <h2>{$L.pwgb_title}</h2>
</div>

<div id="pwgb" data-ws="{$PWGB_WS}" data-dl="{$PWGB_DL}" data-token="{$PWGB_TOKEN}">
<script type="application/json" id="pwgb-init">{$PWGB_INIT}</script>
<script type="application/json" id="pwgb-i18n">{$PWGB_I18N}</script>

{if $PWGB_ERROR}
  <p class="pwgb-err">{$PWGB_ERROR}</p>
{/if}

<fieldset>
  <legend>{$L.pwgb_start_legend}</legend>
  <label><input type="checkbox" id="pwgb-direct"> <strong>{$L.pwgb_direct_label}</strong>
    <span class="pwgb-note">{$L.pwgb_direct_note}</span></label>
  <div class="pwgb-btns" id="pwgb-start" style="margin-top:8px">
    <button type="button" id="pwgb-b-db">{$L.pwgb_btn_db}</button>
    <button type="button" id="pwgb-b-full"{if !$PWGB_HAS_ZIP} disabled{/if}>{$L.pwgb_btn_full}</button>
    <button type="button" id="pwgb-b-files"{if !$PWGB_HAS_ZIP} disabled{/if}>{$L.pwgb_btn_files}</button>
  </div>
  {if !$PWGB_HAS_ZIP}<p class="pwgb-err">{$L.pwgb_no_zip_warn}</p>{/if}

  <div id="pwgb-progress" style="display:none">
    <div class="pwgb-bar"><div id="pwgb-bar"></div></div>
    <div id="pwgb-msg"></div>
    <div style="margin-top:8px">
      <button type="button" id="pwgb-b-resume" style="display:none">{$L.pwgb_btn_resume}</button>
      <button type="button" id="pwgb-b-cancel">{$L.pwgb_btn_cancel}</button>
    </div>
    <p class="pwgb-note">{$L.pwgb_keep_open}</p>
    <pre id="pwgb-log"></pre>
  </div>
</fieldset>

<fieldset>
  <legend>{$L.pwgb_sets_legend}</legend>
  {if empty($PWGB_SETS)}
    <p>{$L.pwgb_no_sets}</p>
  {else}
  <table class="pwgb-tbl">
    <tr><th>{$L.pwgb_th_date}</th><th>{$L.pwgb_th_content}</th><th>{$L.pwgb_th_size}</th><th>{$L.pwgb_th_files}</th><th></th></tr>
    {foreach from=$PWGB_SETS item=set}
    <tr>
      <td>{$set.date}{if !$set.complete}<br><span class="pwgb-err">{$L.pwgb_incomplete}</span>{/if}</td>
      <td>{if $set.has_db}{$L.pwgb_content_db}{/if}{if $set.has_db && $set.has_files} + {/if}{if $set.has_files}{$L.pwgb_content_albums}{/if}</td>
      <td>{$set.size}</td>
      <td class="pwgb-files">{foreach from=$set.files item=f}<a href="{$f.url}">{$f.name}</a> <span class="pwgb-note">({$f.size})</span><br>{/foreach}</td>
      <td><button type="button" class="pwgb-del" data-id="{$set.id}">{$L.pwgb_btn_delete}</button></td>
    </tr>
    {/foreach}
  </table>
  {/if}
  <p class="pwgb-note">
    {$L.pwgb_storage}: {$PWGB_STORE}<br>
    {$L.pwgb_free}
    {$L.pwgb_same_host_note}
  </p>
</fieldset>

<fieldset>
  <legend>{$L.pwgb_settings_legend}</legend>
  <form method="post" action="">
    <input type="hidden" name="pwg_token" value="{$PWGB_TOKEN}">

    <p><strong>{$L.pwgb_dirs_question}</strong></p>
    {foreach from=$PWGB_DIRS item=d}
      <label><input type="checkbox" name="dirs[]" value="{$d.key}"{if $d.checked} checked{/if}> {$d.label}</label>
    {/foreach}

    <p style="margin-top:14px"><strong>{$L.pwgb_more_options}</strong></p>
    <label>{$L.pwgb_part_pre} <input type="number" name="part_mb" min="10" max="500" value="{$PWGB_CFG.part_mb}"> MB
      <span class="pwgb-note">{$L.pwgb_part_note}</span></label>
    <label>{$L.pwgb_keep_pre} <input type="number" name="keep" min="0" max="100" value="{$PWGB_CFG.keep}"> {$L.pwgb_keep_post}
      <span class="pwgb-note">{$L.pwgb_keep_note}</span></label>
    <label><input type="checkbox" name="skip_history" value="1"{if $PWGB_CFG.skip_history} checked{/if}>
      {$L.pwgb_skip_history} <span class="pwgb-note">{$L.pwgb_skip_history_note}</span></label>
    <label>{$L.pwgb_store_label}<br>
      <input type="text" class="wide" name="store_dir" value="{$PWGB_CFG.store_dir|escape:'html'}" placeholder="{$L.pwgb_store_placeholder|escape:'html'}"></label>

    <p style="margin-top:14px"><strong>{$L.pwgb_cron_head}</strong></p>
    <label>{$L.pwgb_auto_db_pre} <input type="number" name="auto_db_hours" min="0" value="{$PWGB_CFG.auto_db_hours}"> {$L.pwgb_auto_db_post} <span class="pwgb-note">{$L.pwgb_off_note}</span></label>
    <label>{$L.pwgb_auto_files_pre} <input type="number" name="auto_files_hours" min="0" value="{$PWGB_CFG.auto_files_hours}"> {$L.pwgb_auto_files_post} <span class="pwgb-note">{$L.pwgb_off_note}</span></label>
    <p class="pwgb-note">{$L.pwgb_cron_help}</p>
    <input type="text" class="wide" readonly value="{$PWGB_CRON_URL}" onclick="this.select()">
    <label><input type="checkbox" name="new_cron_key" value="1"> {$L.pwgb_new_key}</label>

    <p style="margin-top:14px"><button type="submit" name="pwgb_save" value="1">{$L.pwgb_btn_save}</button></p>
  </form>
</fieldset>

<p class="pwgb-note">
  {if $PWGB_HAS_GZ}{$L.pwgb_tech_gz}{else}{$L.pwgb_tech_nogz}{/if}
</p>
</div>

{literal}
<script>
(function () {
  var root = document.getElementById('pwgb');
  var WS = root.getAttribute('data-ws'), TOKEN = root.getAttribute('data-token'), DL = root.getAttribute('data-dl');
  var INIT = {}, I18N = {};
  try { INIT = JSON.parse(document.getElementById('pwgb-init').textContent); } catch (e) {}
  try { I18N = JSON.parse(document.getElementById('pwgb-i18n').textContent); } catch (e) {}

  // Uebersetzter Text; %s / %d werden der Reihe nach durch die Argumente ersetzt
  function T(key) {
    var args = Array.prototype.slice.call(arguments, 1), i = 0;
    return (I18N[key] || key).replace(/%[sd]/g, function () { return args[i++]; });
  }

  var el = function (id) { return document.getElementById(id); };
  var startBox = el('pwgb-start'), prog = el('pwgb-progress'), bar = el('pwgb-bar'),
      msg = el('pwgb-msg'), logEl = el('pwgb-log'),
      bResume = el('pwgb-b-resume'), bCancel = el('pwgb-b-cancel');
  var running = false, fails = 0;

  function api(method, params) {
    var body = new URLSearchParams();
    body.set('pwg_token', TOKEN);
    for (var k in (params || {})) body.set(k, params[k]);
    return fetch(WS + '&method=' + method, { method: 'POST', body: body, credentials: 'same-origin' })
      .then(function (r) { return r.text(); })
      .then(function (t) {
        var j;
        try { j = JSON.parse(t); } catch (e) { throw new Error(T('pwgb_js_bad_response')); }
        if (j.stat !== 'ok') throw new Error(j.message || T('pwgb_js_unknown_error'));
        return j.result;
      });
  }

  function render(s) {
    prog.style.display = '';
    bar.style.width = (s.percent || 0) + '%';
    msg.textContent = (s.percent || 0) + ' % - ' + (s.message || '');
    logEl.textContent = (s.log || []).join('\n');
    logEl.scrollTop = logEl.scrollHeight;
  }

  function setBusy(b) {
    var btns = startBox.getElementsByTagName('button');
    for (var i = 0; i < btns.length; i++) btns[i].disabled = b;
    bResume.style.display = 'none';
  }

  function stopWithError(text) {
    running = false;
    msg.textContent = text;
    bResume.style.display = '';
  }

  // Direkt-Modus: Datei holen, Groesse pruefen, im Browser speichern
  function fetchFile(id, f) {
    var url = DL + '?id=' + encodeURIComponent(id) + '&file=' + encodeURIComponent(f.name) + '&pwg_token=' + encodeURIComponent(TOKEN);
    return fetch(url, { credentials: 'same-origin' }).then(function (r) {
      if (!r.ok) throw new Error(T('pwgb_js_dl_http', r.status));
      return r.blob();
    }).then(function (b) {
      if (b.size !== f.bytes) throw new Error(T('pwgb_js_dl_incomplete', b.size, f.bytes));
      var a = document.createElement('a'), u = URL.createObjectURL(b);
      a.href = u; a.download = 'piwigo-' + id + '_' + f.name;
      document.body.appendChild(a); a.click();
      setTimeout(function () { URL.revokeObjectURL(u); document.body.removeChild(a); }, 15000);
    });
  }

  function fetchWithRetry(id, f, n) {
    return fetchFile(id, f).catch(function (e) {
      if (n <= 1) throw e;
      logEl.textContent += '\n' + T('pwgb_js_retry', e.message);
      return new Promise(function (res) { setTimeout(res, 2000); }).then(function () { return fetchWithRetry(id, f, n - 1); });
    });
  }

  // Alle bereitstehenden Dateien nacheinander holen und auf dem Server freigeben (loeschen)
  function deliver(s) {
    var p = Promise.resolve();
    (s.ready || []).forEach(function (f) {
      p = p.then(function () {
        msg.textContent = T('pwgb_js_downloading', f.name, Math.round(f.bytes / 1048576 * 10) / 10);
        return fetchWithRetry(s.id, f, 3);
      }).then(function () {
        return api('pwg.backup.release', { file: f.name });
      });
    });
    return p;
  }

  function loop() {
    if (!running) return;
    api('pwg.backup.step').then(function (s) {
      fails = 0;
      render(s);
      if (s.phase === 'done') {
        running = false;
        msg.textContent = T('pwgb_js_done_reload');
        setTimeout(function () { window.location.href = window.location.href; }, 1500);
        return;
      }
      if (s.phase === 'idle') { running = false; return; }
      if (s.error) { stopWithError(T('pwgb_js_error_resume', s.error)); return; }
      if (s.ready && s.ready.length) {
        deliver(s).then(function () { setTimeout(loop, 100); })
          .catch(function (e) { stopWithError(T('pwgb_js_download_error_resume', e.message)); });
        return;
      }
      setTimeout(loop, s.phase === 'busy' ? 3000 : 100);
    }).catch(function (e) {
      fails++;
      logEl.textContent += '\n' + e.message + ' ' + T('pwgb_js_attempt', fails);
      if (fails >= 4) { stopWithError(T('pwgb_js_abort_many', e.message)); return; }
      setTimeout(loop, 3000);
    });
  }

  function begin(type) {
    var direct = el('pwgb-direct').checked;
    setBusy(true);
    prog.style.display = '';
    msg.textContent = T('pwgb_js_starting');
    api('pwg.backup.start', { type: type, direct: direct ? '1' : '0' }).then(function (s) {
      render(s);
      running = true; fails = 0; loop();
    }).catch(function (e) {
      setBusy(false);
      msg.textContent = T('pwgb_js_error', e.message);
    });
  }

  el('pwgb-b-db').onclick    = function () { begin('db'); };
  el('pwgb-b-full').onclick  = function () { begin('full'); };
  el('pwgb-b-files').onclick = function () { begin('files'); };

  bResume.onclick = function () { bResume.style.display = 'none'; running = true; fails = 0; loop(); };
  bCancel.onclick = function () {
    if (!window.confirm(T('pwgb_js_confirm_cancel'))) return;
    running = false;
    setTimeout(function () {
      api('pwg.backup.cancel').then(function () { window.location.href = window.location.href; })
        .catch(function (e) { msg.textContent = e.message; });
    }, 1500);
  };

  var dels = document.querySelectorAll('.pwgb-del');
  Array.prototype.forEach.call(dels, function (b) {
    b.onclick = function () {
      if (!window.confirm(T('pwgb_js_confirm_delete'))) return;
      api('pwg.backup.delete', { id: b.getAttribute('data-id') })
        .then(function () { window.location.href = window.location.href; })
        .catch(function (e) { window.alert(e.message); });
    };
  });

  // Unterbrochener Job beim Laden der Seite
  if (INIT && INIT.phase && INIT.phase !== 'idle') {
    setBusy(true);
    render(INIT);
    msg.textContent = T('pwgb_js_unfinished', INIT.message || '');
    bResume.style.display = '';
  }
})();
</script>
{/literal}
