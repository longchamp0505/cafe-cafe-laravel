if (!document.querySelector('header.contact')) {
  window.addEventListener('scroll', function() {
    const nav = document.querySelector('nav');
    if (window.scrollY > 100) {
      nav.classList.add('motion');
    } else {
      nav.classList.remove('motion');
    }
  });
}

document.querySelector('.jump').addEventListener('click', function() {
  window.scrollTo({
    top: 0,
    behavior: 'smooth'
  });
});

window.addEventListener('scroll', function() {
    const jumpButton = document.querySelector('.jump');
    const main = document.querySelector('main');
    const mainPosition = main.getBoundingClientRect().top;

    if (mainPosition <= 0) {
        jumpButton.classList.add('show');
    } else {
        jumpButton.classList.remove('show');
    }
});

document.addEventListener('DOMContentLoaded', function() {
  const menuButton = document.querySelector('.sp');  // ハンバーガー
  const spMenu = document.querySelector('.sp_nav');  // メニュー本体

  menuButton.addEventListener('click', function() {
    spMenu.classList.toggle('active');  // activeクラスを付け外し
  });
});

window.addEventListener('scroll', function() {
  const sp_nav = document.querySelector('.sp_nav');

  if (window.scrollY > 100) {
    sp_nav.classList.add('sp_nav_motion');
  } else {
    sp_nav.classList.remove('sp_nav_motion');
  }
});

// サインイン
// サインインボタン（PC用）
const signinBtn = document.querySelector('.signin._click');

// ハンバーガーメニュー内のサインインボタン（スマホ用）
const spSigninBtn = document.querySelector('.sp_signin._click');

const overlay = document.getElementById('overlay');

function openModal() {
  overlay.style.display = 'flex';
  setTimeout(() => {
    overlay.classList.add('active');
  }, 10);
}

signinBtn.addEventListener('click', openModal);
spSigninBtn.addEventListener('click', openModal);

// モーダル閉じる処理（overlayクリック時）
overlay.addEventListener('click', function(e) {
  if (e.target === overlay) {
    overlay.classList.remove('active');
    setTimeout(() => {
      overlay.style.display = 'none';
    }, 300);
  }
});
