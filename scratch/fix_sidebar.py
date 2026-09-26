import re

path = r'd:\PROJECT MAGANG\purchase_order\resources\views\layouts\app.blade.php'
with open(path, 'r', encoding='utf-8') as f:
    content = f.read()

# Make sidebar a vibrant pink gradient
content = content.replace('bg-gradient-to-br from-[#fff0f3] via-[#ffe4e6] to-[#fce7f3] text-slate-700 z-50 flex flex-col justify-between border-r border-pink-200/60 shadow-xl',
                          'bg-gradient-to-b from-[#ff3b7c] to-[#d91244] text-white z-50 flex flex-col justify-between border-r border-pink-500/50 shadow-2xl')

# Fix borders
content = content.replace('border-b border-pink-200/50', 'border-b border-white/10')
content = content.replace('border-t border-pink-200/50', 'border-t border-white/10')

# Logo -> Make it pure white so it doesn't clash with the vibrant pink
content = content.replace('class="h-14 w-auto max-w-[210px] object-contain"', 'class="h-14 w-auto max-w-[210px] object-contain brightness-0 invert opacity-95"')
content = content.replace('class="h-10 w-auto object-contain hidden"', 'class="h-10 w-auto object-contain hidden brightness-0 invert opacity-95"')

# Active items
content = content.replace('bg-white text-rose-600 font-bold shadow-sm ring-1 ring-pink-100', 'bg-white/20 text-white font-bold border border-white/20 shadow-sm')
content = content.replace('bg-white border border-pink-100 shadow-sm', 'bg-white/20 border border-white/20 shadow-sm')

# Hover items
content = content.replace('hover:bg-white/60', 'hover:bg-white/15')

# Text colors
content = content.replace('text-slate-800', 'text-white/95')
content = content.replace('text-[10px] font-bold text-slate-400', 'text-[10px] font-bold text-white/60')
content = content.replace('text-slate-500 font-medium', 'text-white/80 font-medium')
content = content.replace('text-slate-400', 'text-white/70')
content = content.replace('hover:text-rose-600', 'hover:text-white')
content = content.replace('text-rose-600', 'text-white drop-shadow-sm')

with open(path, 'w', encoding='utf-8') as f:
    f.write(content)
print('Done converting sidebar to vibrant pink')
