async function api(path, opts={}){
  const res = await fetch(path, Object.assign({headers: {'Content-Type':'application/json'}}, opts));
  return res.json();
}

let currentUser = null;

async function init(){
  const me = await api('api/me.php');
  currentUser = me && me.ok ? me.user : null;

  document.getElementById('postBox').style.display = currentUser ? 'block' : 'none';
  document.getElementById('loginHint').style.display = currentUser ? 'none' : 'block';

  document.getElementById('postSubmit').addEventListener('click', createPost);
  loadPosts();
}

function fmtDate(s){
  const d = new Date(s);
  return d.toLocaleString();
}

async function loadPosts(){
  const wrap = document.getElementById('posts');
  wrap.innerHTML = '<p>Loading...</p>';
  const data = await api('api/community_posts_list.php');
  if(!data.ok){ wrap.innerHTML = '<p>Failed to load posts.</p>'; return; }
  wrap.innerHTML = '';
  data.posts.forEach(p => wrap.appendChild(renderPostCard(p)));
}

function renderPostCard(p){
  const card = document.createElement('div');
  card.className = 'post-card';
  const preview = p.content.length > 160 ? p.content.slice(0,160) + '…' : p.content;

  card.innerHTML = `
    <div class="post-head">
      <div class="post-author">@${p.username}</div>
      <div class="post-date">${fmtDate(p.created_at)}</div>
    </div>
    <div class="post-preview">${escapeHtml(preview)}</div>
    <div class="card-actions">
      <button class="comment-toggle">Comments (${p.comments_count})</button>
    </div>
    <div class="comment-box" style="display:none;">
      <div class="comments"></div>
      ${currentUser ? `
      <div class="add-comment">
        <input type="text" placeholder="Write a comment..." />
        <button>Send</button>
      </div>` : ''}
    </div>
  `;

  const toggle = card.querySelector('.comment-toggle');
  const box = card.querySelector('.comment-box');
  const commentsEl = card.querySelector('.comments');
  toggle.addEventListener('click', async () => {
    if(box.style.display === 'none'){
      box.style.display = 'block';
      commentsEl.innerHTML = '<p>Loading comments...</p>';
      const res = await api(`api/community_comments_list.php?post_id=${p.id}`);
      if(res.ok){
        commentsEl.innerHTML = '';
        if(res.comments.length === 0){ commentsEl.innerHTML = '<p>No comments yet.</p>'; }
        res.comments.forEach(c => {
          const div = document.createElement('div');
          div.className = 'comment';
          div.innerHTML = `<div>${escapeHtml(c.comment)}</div><small>@${c.username} • ${fmtDate(c.created_at)}</small>`;
          commentsEl.appendChild(div);
        });
      } else {
        commentsEl.innerHTML = '<p>Failed to load comments.</p>';
      }
    } else {
      box.style.display = 'none';
    }
  });

  if(currentUser){
    const input = card.querySelector('.add-comment input');
    const btn = card.querySelector('.add-comment button');
    btn.addEventListener('click', async () => {
      const text = input.value.trim();
      if(!text) return;
      const res = await api('api/community_comment_create.php', {method:'POST', body: JSON.stringify({post_id: p.id, comment: text})});
      if(res.ok){
        input.value='';
        const c = res.comment;
        const div = document.createElement('div');
        div.className = 'comment';
        div.innerHTML = `<div>${escapeHtml(c.comment)}</div><small>@${c.username} • ${fmtDate(c.created_at)}</small>`;
        commentsEl.appendChild(div);
        // bump count in button label
        const m = toggle.textContent.match(/\d+/);
        if(m){ toggle.textContent = `Comments (${parseInt(m[0],10)+1})`; }
      } else {
        alert(res.error || 'Failed to comment');
      }
    });
  }

  return card;
}

async function createPost(){
  const ta = document.getElementById('postContent');
  const content = ta.value.trim();
  if(!content){ return alert('Write something first.'); }
  const res = await api('api/community_post_create.php', {method:'POST', body: JSON.stringify({content})});
  if(res.ok){
    ta.value='';
    // Prepend new post
    const wrap = document.getElementById('posts');
    wrap.prepend(renderPostCard(Object.assign({comments_count:0}, res.post)));
  } else {
    alert(res.error || 'Failed to post');
  }
}

function escapeHtml(str){
  return str.replace(/[&<>"']/g, s => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[s]));
}

document.addEventListener('DOMContentLoaded', init);
