<?php

namespace CassandraNative\Compression;

class Lz4RawCompressor extends Lz4Compressor
{
    /**
     * @inheritDoc
     */
    public function compress(string $data): string|false
    {
        $len = strlen($data);

        if (($data = lz4_compress_raw($data)) === false) {
            return false;
        }

        return pack('N', $len) . $data;
    }

    /**
     * @inheritDoc
     */
    public function uncompress(string $data): string|false
    {
        ['len' => $len, 'body' => $body] = unpack('N1len/a*body', $data);

        // Some responses from Cassandra are empty and PHP LZ4 doesn't like that
        if ($len === 0) {
            return '';
        }

        return lz4_uncompress_raw($body, $len);
    }
}
