const fs = require('fs');

function walk(dir) {
    let results = [];
    const list = fs.readdirSync(dir);
    list.forEach(file => {
        file = dir + '/' + file;
        const stat = fs.statSync(file);
        if (stat && stat.isDirectory()) { 
            results = results.concat(walk(file));
        } else { 
            if (file.endsWith('.blade.php')) results.push(file);
        }
    });
    return results;
}

const files = walk('d:/Projects/Laravel/austro_erp - Copy-4.6.26/resources/views/kiln');
files.forEach(file => {
    let content = fs.readFileSync(file, 'utf8');

    // Ensure form is inline
    content = content.replace(/(<form[^>]*action=\"[^\"]*destroy[^\"]*\"[^>]*>)/g, (match) => {
        if (!match.includes('style=')) {
            return match.replace('>', ' style="margin:0; display:inline-block;">');
        } else if (!match.includes('margin:0')) {
            return match.replace('style="', 'style="margin:0; display:inline-block; ');
        }
        return match;
    });

    // Make sure td wrapper is nowrap and aligned
    content = content.replace(/<td style=\"display:flex;\s*gap:6px;\">/g, '<td style="display:flex; flex-wrap:nowrap; gap:6px; align-items:center;">');
    content = content.replace(/<div style=\"display:flex;gap:5px;\">/g, '<div style="display:flex; flex-wrap:nowrap; gap:5px; align-items:center;">');

    if (content !== fs.readFileSync(file, 'utf8')) {
        fs.writeFileSync(file, content);
        console.log('Updated layout in', file);
    }
});
