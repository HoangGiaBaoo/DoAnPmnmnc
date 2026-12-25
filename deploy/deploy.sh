#!/usr/bin/env bash
# Chạy TRÊN máy ảo, GitHub Actions gọi qua SSH:
#   printf '%s' "$TOKEN" | ssh deploy@<máy ảo> "bash torano/deploy.sh <mã commit> <tài khoản GitHub>"
# Token đi qua stdin nên không nằm trong lệnh, hết hạn khi lần chạy CI kết thúc.
# Quay về bản cũ bằng tay: cd ~/torano && IMAGE_TAG=<mã commit cũ> docker compose up -d
set -euo pipefail
cd "$(dirname "$0")"

IMAGE=ghcr.io/hoanggiabaoo/doanpmnmnc
export IMAGE_TAG="${1:?thiếu mã commit}"
GITHUB_USER="${2:?thiếu tài khoản GitHub}"

docker login ghcr.io -u "$GITHUB_USER" --password-stdin >/dev/null
trap 'docker logout ghcr.io >/dev/null 2>&1 || true' EXIT

# Kéo image xong mới đụng tới bản đang chạy; mạng lỗi thì trang web vẫn chạy bản cũ.
docker compose pull --quiet app

# --wait: chờ tới khi MySQL và /up đều báo khỏe, quá 3 phút coi như thất bại.
if ! docker compose up -d --wait --wait-timeout 180; then
    docker compose ps
    docker compose logs --tail=80 app
    exit 1
fi
# Ghi lại bản đang chạy để "docker compose up -d" gõ tay về sau vẫn dùng đúng bản này.
sed -i '/^IMAGE_TAG=/d' .env && echo "IMAGE_TAG=$IMAGE_TAG" >> .env

# Giữ 3 bản gần nhất để quay lại khi cần, xóa bản cũ hơn cho khỏi đầy đĩa. Không đụng image của dự án khác.
docker images "$IMAGE" --format '{{.Tag}}' | tail -n +4 | while read -r tag; do
    docker rmi "$IMAGE:$tag" >/dev/null 2>&1 || true
done
docker compose ps
