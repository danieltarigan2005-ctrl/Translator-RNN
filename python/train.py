
import os
import pickle
import numpy as np
import pandas as pd
import tensorflow as tf

from tensorflow.keras.preprocessing.text import Tokenizer
from tensorflow.keras.preprocessing.sequence import pad_sequences
from tensorflow.keras.models import Model
from tensorflow.keras.layers import (
    Input,
    Embedding,
    SimpleRNN,
    Dense,
    Concatenate,
    RepeatVector,
    TimeDistributed
)

# =====================================
# 1. PENGATURAN
# =====================================

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
PROJECT_DIR = os.path.dirname(BASE_DIR)

DATASET_PATH = os.path.join(
    PROJECT_DIR, "dataset", "indonesia_english.csv"
)

MODEL_DIR = os.path.join(BASE_DIR, "model")
os.makedirs(MODEL_DIR, exist_ok=True)

MODEL_PATH = os.path.join(MODEL_DIR, "translator.keras")
TOKENIZER_PATH = os.path.join(MODEL_DIR, "tokenizer.pkl")

MAX_WORDS = 10000
EMBEDDING_DIM = 128
RNN_UNITS = 256
EPOCHS = 200
BATCH_SIZE = 16

# =====================================
# 2. MEMBACA DATASET
# =====================================

df = pd.read_csv(DATASET_PATH)

df = df.dropna(subset=["indonesia", "english"])
df["indonesia"] = df["indonesia"].astype(str).str.strip().str.lower()
df["english"] = df["english"].astype(str).str.strip().str.lower()

df = df[
    (df["indonesia"] != "") &
    (df["english"] != "")
]

df = df.drop_duplicates()

print("Jumlah data Indonesia-Inggris:", len(df))

# Arah terjemahan dibuat dua arah.
pairs = []

for _, row in df.iterrows():
    pairs.append((row["indonesia"], row["english"]))
    pairs.append((row["english"], row["indonesia"]))

print("Total pasangan dua arah:", len(pairs))

# =====================================
# 3. MENYIAPKAN KALIMAT
# =====================================

input_texts = []
target_texts = []

for source, target in pairs:
    input_texts.append(source)
    target_texts.append("startseq " + target + " endseq")

# =====================================
# 4. TOKENIZER
# =====================================

tokenizer = Tokenizer(
    num_words=MAX_WORDS,
    filters="",
    lower=True,
    oov_token="<unk>"
)

tokenizer.fit_on_texts(input_texts + target_texts)

input_sequences = tokenizer.texts_to_sequences(input_texts)
target_sequences = tokenizer.texts_to_sequences(target_texts)

vocab_size = min(
    MAX_WORDS,
    len(tokenizer.word_index) + 1
)

max_input_length = max(len(x) for x in input_sequences)
max_target_length = max(len(x) for x in target_sequences)

# =====================================
# 5. PADDING
# =====================================

encoder_input = pad_sequences(
    input_sequences,
    maxlen=max_input_length,
    padding="post"
)

decoder_full = pad_sequences(
    target_sequences,
    maxlen=max_target_length,
    padding="post"
)

decoder_input = decoder_full[:, :-1]
decoder_target = decoder_full[:, 1:]

# Abaikan padding saat menghitung loss.
sample_weights = (decoder_target != 0).astype("float32")

# =====================================
# 6. MODEL SIMPLE RNN
# =====================================

encoder_inputs = Input(
    shape=(max_input_length,),
    name="encoder_input"
)

encoder_embedding_layer = Embedding(
    vocab_size,
    EMBEDDING_DIM,
    mask_zero=True,
    name="encoder_embedding"
)

encoder_embedding = encoder_embedding_layer(encoder_inputs)

encoder_rnn = SimpleRNN(
    RNN_UNITS,
    return_state=True,
    name="encoder_rnn"
)

_, encoder_state = encoder_rnn(encoder_embedding)

decoder_inputs = Input(
    shape=(max_target_length - 1,),
    name="decoder_input"
)

decoder_embedding_layer = Embedding(
    vocab_size,
    EMBEDDING_DIM,
    mask_zero=True,
    name="decoder_embedding"
)

decoder_embedding = decoder_embedding_layer(decoder_inputs)

# Menggabungkan informasi encoder ke setiap langkah decoder.
context = RepeatVector(max_target_length - 1)(encoder_state)

decoder_combined = Concatenate()([
    decoder_embedding,
    context
])

decoder_rnn = SimpleRNN(
    RNN_UNITS,
    return_sequences=True,
    name="decoder_rnn"
)

decoder_outputs = decoder_rnn(decoder_combined)

output_layer = TimeDistributed(
    Dense(vocab_size, activation="softmax"),
    name="output_layer"
)

outputs = output_layer(decoder_outputs)

model = Model(
    [encoder_inputs, decoder_inputs],
    outputs
)

# =====================================
# 7. KOMPILASI
# =====================================

model.compile(
    optimizer=tf.keras.optimizers.Adam(learning_rate=0.001),
    loss="sparse_categorical_crossentropy",
    weighted_metrics=["accuracy"]
)

model.summary()

# =====================================
# 8. TRAINING
# =====================================

print("\nMemulai pelatihan SimpleRNN...")

model.fit(
    [encoder_input, decoder_input],
    decoder_target,
    sample_weight=sample_weights,
    epochs=EPOCHS,
    batch_size=BATCH_SIZE,
    shuffle=True,
    verbose=1
)

# =====================================
# 9. SIMPAN MODEL
# =====================================

model.save(MODEL_PATH)

metadata = {
    "max_input_length": max_input_length,
    "max_target_length": max_target_length,
    "vocab_size": vocab_size
}

with open(TOKENIZER_PATH, "wb") as file:
    pickle.dump(
        {
            "tokenizer": tokenizer,
            "metadata": metadata
        },
        file
    )

print("\nPelatihan selesai!")
print("Model:", MODEL_PATH)
print("Tokenizer:", TOKENIZER_PATH)
