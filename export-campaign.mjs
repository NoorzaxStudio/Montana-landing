// Run from the repository root after a production build with NEXT_PUBLIC_SITE_URL set.
import { readFileSync, writeFileSync, mkdirSync, readdirSync } from 'node:fs'
import { dirname } from 'node:path'
const html = readFileSync('.next/server/app/landing.html', 'utf8')
if (!html.includes('https://montanafx.com/landing"') || !html.includes('id="campaign"')) throw Error('Check production URL and campaign build')
const paths = new Set()
function copy(source, dest) {
  if(paths.has(dest)) return
  paths.add(dest)
  mkdirSync(dirname(dest),{recursive:true})
  const data = readFileSync(source)
  writeFileSync(dest,data)
  if (source.endsWith('.css')) collect(data.toString())
}
function collect(text){
  for(const [path] of text.matchAll(/\/_next\/static\/[\w./-]+\.(?:css|js|woff2)/g)){
    copy('.next/'+path.slice(7),'bluehost'+path)
  }
}
collect(html)
for(const name of readdirSync('public/yektanet')) copy('public/yektanet/'+name,'bluehost/yektanet/'+name)
copy('.next/server/app/landing.html','bluehost/landing.html')
console.log('Campaign files:', paths.size)
