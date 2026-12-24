#!/usr/bin/env bash
# Commit và push bằng đúng tài khoản người phụ trách (nhóm 4 người dùng chung một máy).
#   bash scripts/git-nhom.sh <tài khoản> commit "<nội dung>"   (nhớ git add trước)
#   bash scripts/git-nhom.sh <tài khoản> push
set -euo pipefail
REPO="HoangGiaBaoo/DoAnPmnmnc"

case "${1:-}" in
    hoanggiabaoo)      LOGIN=HoangGiaBaoo;      ID=198085599 ;;
    saker205)          LOGIN=SAKER205;          ID=178500943 ;;
    hachatchoi)        LOGIN=hachatchoi;        ID=207566142 ;;
    hoanglongchatchoi) LOGIN=hoanglongchatchoi; ID=240676276 ;;
    *) echo "Tài khoản: hoanggiabaoo | saker205 | hachatchoi | hoanglongchatchoi" >&2; exit 1 ;;
esac

# Email noreply của GitHub: commit vẫn tính cho tài khoản mà không lộ email thật.
EMAIL="$ID+$LOGIN@users.noreply.github.com"

case "${2:-}" in
    commit) git -c user.name="$LOGIN" -c user.email="$EMAIL" commit -m "${3:?Thiếu nội dung commit}" ;;
    push)   git push "https://$LOGIN@github.com/$REPO.git" HEAD:main && git fetch -q origin ;;
    *) echo "Lệnh: commit \"<nội dung>\" | push" >&2; exit 1 ;;
esac
