// フッターボタンのクリックイベント と フォーム入力チェック
document.addEventListener('DOMContentLoaded', function() {
    // フッターボタンの処理
    // ボタンの取得（document.querySelectorを使用）
    const footerButton = document.querySelector('button#footerButton');
    
    // 各セクションの要素を取得
    const header = document.querySelector('header');
    const aside = document.querySelector('aside');
    const main = document.querySelector('main');
    const footer = document.querySelector('footer');
    
    // 4色を配列に保存
    const colors = ['#add8e6', '#ffcccc', '#ffffcc', '#f5f5f5']; 
    
    // セクションの順番を定義
    const sections = [
        { element: aside, name: 'aside', fixedColorIndex: 0 },  
        { element: header, name: 'header', fixedColorIndex: 1 }, 
        { element: main, name: 'main', fixedColorIndex: 2 },     
        { element: footer, name: 'footer', fixedColorIndex: 3 }   
    ];
    
    // 各セクションの現在の色
    const colorIndices = {};
    sections.forEach(function(section) {
        const savedIndex = localStorage.getItem(section.name + 'ColorIndex');
        if (savedIndex !== null) {
            colorIndices[section.name] = parseInt(savedIndex, 10);
        } else {
            // 初期状態：各セクション色を表示
            colorIndices[section.name] = section.fixedColorIndex;
        }
    });
    
    // 現在どのセクションを変更するか（localStorageから読み込む、なければ0）
    let currentSectionIndex = parseInt(localStorage.getItem('currentSectionIndex') || '0', 10);
    
    // ページ読み込み時に保存された色を適用
    sections.forEach(function(section) {
        if (section.element) {
            section.element.style.backgroundColor = colors[colorIndices[section.name]];
        }
    });

    if (footerButton) {
        footerButton.addEventListener('click', function() {
            // 現在のセクションの色を次の色に変更（4色を循環）
            const currentSection = sections[currentSectionIndex];
            if (currentSection && currentSection.element) {
                // 色のインデックスを1つ進める（循環）
                colorIndices[currentSection.name] = (colorIndices[currentSection.name] + 1) % colors.length;
                currentSection.element.style.backgroundColor = colors[colorIndices[currentSection.name]];
                
                // localStorageに保存
                localStorage.setItem(currentSection.name + 'ColorIndex', colorIndices[currentSection.name].toString());
            }
            
            // 次のセクションに移動（循環）
            currentSectionIndex = (currentSectionIndex + 1) % sections.length;
            localStorage.setItem('currentSectionIndex', currentSectionIndex.toString());
        });
    }

    // フォーム送信前の必須チェックと確認ダイアログ
    const form = document.querySelector('form[action="confirm.php"]');
    if (form) {
        form.addEventListener('submit', function(event) {
            // DOM を使ってフォームの値を取得
            const name = form.elements['name'].value.trim();
            const companyName = form.elements['company'].value.trim();
            const email = form.elements['email'].value.trim();
            const age = form.elements['age'].value.trim();
            const message = form.elements['message'].value.trim();

            // いずれか1つでも空なら送信キャンセルしてアラート表示
            if (name === '' || companyName === '' || email === '' || age === '' || message === '') {
                alert('必須項目が未入力です。入力内容をご確認ください。');
                event.preventDefault();
                return;
            }

            // すべて入力されている場合は確認ダイアログを表示
            const confirmMessage =
                '下記の内容を本当に送信しますか？\n\n' +
                'お名前 ➡ ' + name + '\n' +
                '会社名 ➡ ' + companyName + '\n' +
                'メールアドレス ➡ ' + email + '\n' +
                '年齢 ➡ ' + age + '\n' +
                'お問い合わせ内容 ➡ ' + message;

            const ok = confirm(confirmMessage);
            if (!ok) {
                // キャンセルが押されたら送信を中止
                event.preventDefault();
            }
        });
    }
});