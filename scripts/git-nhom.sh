#!/usr/bin/env bash
# Commit và push bằng đúng tài khoản người phụ trách (nhóm 4 người dùng chung một máy).
#   bash scripts/git-nhom.sh <tài khoản> commit "<nội dung>"   (nhớ git add trước)
#   bash scripts/git-nhom.sh push    đẩy lần lượt từng commit bằng tài khoản của tác giả commit đó
set -euo pipefail
REPO="HoangGiaBaoo/DoAnPmnmnc"

if [ "${1:-}" = push ]; then
    git fetch -q origin
    range=HEAD
    git rev-parse -q --verify origin/main >/dev/null && range=origin/main..HEAD
    git log --reverse --format='%H %an' "$range" | while read -r sha login; do
        git push -q "https://$login@github.com/$REPO.git" "$sha:refs/heads/main" </dev/null
        echo "$login đã push: $(git log -1 --format=%s "$sha")"
    done
    git fetch -q origin
    exit
fi

case "${1:-}" in
    hoanggiabaoo)      LOGIN=HoangGiaBaoo;      ID=198085599 ;;
    saker205)          LOGIN=SAKER205;          ID=178500943 ;;
    hachatchoi)        LOGIN=hachatchoi;        ID=207566142 ;;
    hoanglongchatchoi) LOGIN=hoanglongchatchoi; ID=240676276 ;;
    *) echo "Tài khoản: hoanggiabaoo | saker205 | hachatchoi | hoanglongchatchoi" >&2; exit 1 ;;
esac
[ "${2:-}" = commit ] || { echo 'Lệnh: commit "<nội dung>"' >&2; exit 1; }

# Email noreply của GitHub: commit vẫn tính cho tài khoản mà không lộ email thật.
git -c user.name="$LOGIN" -c user.email="$ID+$LOGIN@users.noreply.github.com" commit -m "${3:?Thiếu nội dung commit}"
