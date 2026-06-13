const fs = require('fs');
const path = require('path');

function walk(dir) {
    let results = [];
    const list = fs.readdirSync(dir);
    list.forEach(file => {
        file = path.join(dir, file);
        const stat = fs.statSync(file);
        if (stat && stat.isDirectory()) { 
            results = results.concat(walk(file));
        } else { 
            if (file.endsWith('.blade.php')) results.push(file);
        }
    });
    return results;
}

const files = walk('d:/Projects/Laravel/austro_erp - Copy-4.6.26/resources/views/grn');
files.forEach(file => {
    let content = fs.readFileSync(file, 'utf8');

    // Remove text " Edit" from inside tbl-edit
    content = content.replace(/(class=\"[^\"]*(tbl-btn-edit|tbl-edit)\"[^>]*>)\s*<i class=\"fa-solid fa-pen\"><\/i>\s*Edit\s*<\/a>/g, '$1<i class="fa-solid fa-pen"></i></a>');
    content = content.replace(/(class=\"[^\"]*(tbl-btn-edit|tbl-edit)\"[^>]*>)\s*<i class=\"fa-solid fa-pen\"><\/i>\s*<\/a>/g, '$1<i class="fa-solid fa-pen"></i></a>');

    // Remove text " Delete" from inside tbl-del
    content = content.replace(/(class=\"[^\"]*(tbl-btn-del|tbl-del)\"[^>]*>)\s*<i class=\"fa-solid fa-trash\"><\/i>\s*Delete\s*<\/button>/g, '$1<i class="fa-solid fa-trash-can"></i></button>');
    content = content.replace(/(class=\"[^\"]*(tbl-btn-del|tbl-del)\"[^>]*>)\s*<i class=\"fa-solid fa-trash\"><\/i>\s*<\/button>/g, '$1<i class="fa-solid fa-trash-can"></i></button>');

    if (content !== fs.readFileSync(file, 'utf8')) {
        fs.writeFileSync(file, content);
        console.log('Updated', file);
    }
});
