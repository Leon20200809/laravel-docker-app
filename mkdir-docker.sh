#!/bin/bash

echo "Bashスクリプト練習！！"

# フォルダ作成
mkdir -p ~/practice_folder

# テキストファイル作成
touch ~/practice_folder/hello.txt

# 内容を書き込む
echo "こんにちはBashの世界へ！" > ~/practice_folder/hello.txt

# 完了表示
echo "✅ フォルダとファイルを作成しました！"