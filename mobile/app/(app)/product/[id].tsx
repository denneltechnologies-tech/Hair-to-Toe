import { Ionicons } from '@expo/vector-icons';
import { router, useLocalSearchParams } from 'expo-router';
import { useCallback, useEffect, useState } from 'react';
import { ActivityIndicator, Image, Linking, Pressable, ScrollView, StyleSheet, Text, View } from 'react-native';

import { Button } from '../../../components/Button';
import { Screen } from '../../../components/Screen';
import { STORAGE_URL } from '../../../constants/config';
import { colors, radius, shadow, spacing, typography } from '../../../constants/theme';
import { ApiError } from '../../../services/api';
import { addToCart } from '../../../services/cart';
import { fetchProduct } from '../../../services/products';
import { useAuthStore } from '../../../stores/authStore';
import { useCartStore } from '../../../stores/cartStore';
import type { GalleryItem, Product } from '../../../types';

export default function ProductDetailScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const productId = Number(id);
  const user = useAuthStore((s) => s.user);
  const setCart = useCartStore((s) => s.setCart);

  const [product, setProduct] = useState<Product | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const [addError, setAddError] = useState<string | null>(null);
  const [adding, setAdding] = useState(false);
  const [selectedImageIndex, setSelectedImageIndex] = useState(0);

  const load = useCallback(async () => {
    try {
      const res = await fetchProduct(productId);
      setProduct(res);
      setError(null);
      setSelectedImageIndex(0);
    } catch (err) {
      setError(err instanceof ApiError ? err.message : 'Failed to load item.');
    } finally {
      setLoading(false);
    }
  }, [productId]);

  useEffect(() => {
    load();
  }, [load]);

  const handleAdd = async () => {
    if (!user) {
      router.push('/login');
      return;
    }
    setAdding(true);
    setAddError(null);
    try {
      const cart = await addToCart(productId);
      setCart(cart);
      router.push('/(app)/(tabs)');
    } catch (err) {
      setAddError(err instanceof ApiError ? err.message : 'Failed to add to cart.');
    } finally {
      setAdding(false);
    }
  };

  if (loading) {
    return (
      <Screen style={styles.center}>
        <ActivityIndicator size="large" color={colors.primary} />
      </Screen>
    );
  }

  if (error || !product) {
    return (
      <Screen style={styles.center}>
        <View style={styles.errorIcon}>
          <Ionicons name="alert-circle-outline" color={colors.danger} size={40} />
        </View>
        <Text style={styles.error}>{error ?? 'Item not found.'}</Text>
        <Button title="Back to Collection" variant="outline" onPress={() => router.back()} />
      </Screen>
    );
  }

  // Construct gallery items
  const galleryItems: GalleryItem[] =
    product.gallery_urls && product.gallery_urls.length > 0
      ? product.gallery_urls
      : product.image_url || product.image
      ? [
          {
            key: 'model',
            label: 'On Model',
            url: product.image_url ?? `${STORAGE_URL}/${product.image}`,
            path: product.image ?? '',
          },
        ]
      : [];

  const currentItem = galleryItems[selectedImageIndex] ?? galleryItems[0];
  const activeImageUrl = currentItem?.url ?? null;
  const isWhiteBg = currentItem?.key === 'white_bg';
  const unavailable = product.status !== 'active';

  return (
    <Screen safeEdges={[]}>
      <ScrollView contentContainerStyle={styles.content}>
        <!-- Main Media Frame -->
        <View style={styles.imageWrap}>
          {activeImageUrl ? (
            <Image
              source={{ uri: activeImageUrl }}
              style={[styles.image, isWhiteBg && styles.imageContain]}
              resizeMode={isWhiteBg ? 'contain' : 'cover'}
            />
          ) : (
            <View style={[styles.image, styles.placeholder]}>
              <Text style={styles.placeholderEmoji}>👗</Text>
            </View>
          )}

          {currentItem?.label ? (
            <View style={styles.viewBadge}>
              <Text style={styles.viewBadgeText}>
                {currentItem.key?.includes('model') ? '👗 ' : currentItem.key?.includes('white_bg') ? '⚪ ' : '📸 '}
                {currentItem.label}
              </Text>
            </View>
          ) : null}
        </View>

        <!-- Gallery Thumbnails / Angle Switcher -->
        {galleryItems.length > 1 ? (
          <ScrollView
            horizontal
            showsHorizontalScrollIndicator={false}
            contentContainerStyle={styles.galleryThumbRow}
          >
            {galleryItems.map((item, idx) => {
              const active = idx === selectedImageIndex;
              const isModel = item.key?.includes('model');
              const isWhite = item.key?.includes('white_bg');
              return (
                <Pressable
                  key={item.key || idx}
                  onPress={() => setSelectedImageIndex(idx)}
                  style={[styles.galleryThumbBtn, active && styles.galleryThumbBtnActive]}
                >
                  <Image source={{ uri: item.url }} style={styles.galleryThumbImg} resizeMode="cover" />
                  <View style={styles.galleryThumbMeta}>
                    <Text style={[styles.galleryThumbLabel, active && styles.galleryThumbLabelActive]}>
                      {item.label}
                    </Text>
                    <Text style={styles.galleryThumbSub}>
                      {isModel ? 'On Model' : isWhite ? 'Studio View' : 'Real Photo'}
                    </Text>
                  </View>
                </Pressable>
              );
            })}
          </ScrollView>
        ) : null}

        {product.has_video && product.video_stream_url ? (
          <Pressable
            style={styles.videoWatchBtn}
            onPress={() => Linking.openURL(product.video_stream_url!)}
          >
            <Ionicons name="play-circle" size={20} color="#c58b2b" />
            <Text style={styles.videoWatchText}>Watch Outfit Runway Video Lookbook 🎬</Text>
          </Pressable>
        ) : null}

        <View style={styles.info}>
          {product.category?.name ? (
            <View style={styles.categoryPill}>
              <Text style={styles.categoryText}>{product.category.name}</Text>
            </View>
          ) : null}
          <Text style={styles.name}>{product.name}</Text>
          <View style={styles.priceRow}>
            <View style={styles.priceBadge}>
              <Text style={styles.price}>GH₵{Number(product.price).toFixed(0)}</Text>
            </View>
          </View>
          {unavailable ? (
            <View style={styles.unavailablePill}>
              <Ionicons name="time-outline" color={colors.danger} size={14} />
              <Text style={styles.unavailableText}>Currently unavailable</Text>
            </View>
          ) : null}
          <View style={styles.divider} />
          <Text style={styles.descLabel}>Outfit Details & Fit</Text>
          <Text style={styles.description}>
            {product.description ?? 'Curated luxury fashion tailored for curvy silhouettes.'}
          </Text>
        </View>
      </ScrollView>

      <View style={styles.footer}>
        {addError ? <Text style={styles.addError}>{addError}</Text> : null}
        <Button
          title={user ? 'Add to Bag' : 'Sign In to Order'}
          onPress={handleAdd}
          loading={adding}
          style={styles.footerBtn}
        />
      </View>
    </Screen>
  );
}

const styles = StyleSheet.create({
  center: {
    flex: 1,
    alignItems: 'center',
    justifyContent: 'center',
    padding: spacing.lg,
  },
  errorIcon: {
    marginBottom: spacing.md,
  },
  error: {
    color: colors.danger,
    fontSize: 16,
    marginBottom: spacing.lg,
    textAlign: 'center',
  },
  content: {
    paddingBottom: 120,
  },
  imageWrap: {
    width: '100%',
    aspectRatio: 0.95,
    backgroundColor: '#F9F6F0',
    position: 'relative',
  },
  image: {
    width: '100%',
    height: '100%',
  },
  imageContain: {
    backgroundColor: '#FFFFFF',
  },
  viewBadge: {
    position: 'absolute',
    top: spacing.md,
    left: spacing.md,
    backgroundColor: 'rgba(25, 22, 20, 0.82)',
    paddingHorizontal: 12,
    paddingVertical: 6,
    borderRadius: radius.full,
  },
  viewBadgeText: {
    color: '#ffffff',
    fontSize: 12,
    fontWeight: '800',
    letterSpacing: 0.3,
  },
  galleryThumbRow: {
    paddingHorizontal: spacing.md,
    paddingVertical: spacing.md,
    gap: spacing.sm,
  },
  galleryThumbBtn: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
    backgroundColor: colors.surface,
    borderWidth: 1.5,
    borderColor: colors.border,
    borderRadius: radius.md,
    padding: 6,
    paddingRight: 12,
  },
  galleryThumbBtnActive: {
    borderColor: colors.accent,
    backgroundColor: '#FFF9F2',
  },
  galleryThumbImg: {
    width: 40,
    height: 48,
    borderRadius: 4,
    backgroundColor: '#eee',
  },
  galleryThumbMeta: {
    justifyContent: 'center',
  },
  galleryThumbLabel: {
    fontSize: 12,
    fontWeight: '700',
    color: colors.dark,
  },
  galleryThumbLabelActive: {
    color: colors.primaryDark,
  },
  galleryThumbSub: {
    fontSize: 10,
    color: colors.textMuted,
    marginTop: 1,
  },
  videoWatchBtn: {
    marginHorizontal: spacing.md,
    marginTop: spacing.xs,
    marginBottom: spacing.sm,
    backgroundColor: '#FFF8EE',
    borderWidth: 1.5,
    borderColor: '#c58b2b',
    borderRadius: radius.md,
    paddingVertical: 10,
    paddingHorizontal: 14,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 8,
  },
  videoWatchText: {
    fontSize: 13,
    fontWeight: '700',
    color: '#85581a',
  },
  placeholder: {
    alignItems: 'center',
    justifyContent: 'center',
    backgroundColor: '#FFF7ED',
  },
  placeholderEmoji: {
    fontSize: 70,
  },
  info: {
    padding: spacing.lg,
  },
  categoryPill: {
    alignSelf: 'flex-start',
    backgroundColor: colors.primaryLight,
    borderRadius: radius.full,
    paddingHorizontal: spacing.md,
    paddingVertical: 5,
    marginBottom: spacing.sm,
  },
  categoryText: {
    color: colors.primaryDark,
    fontSize: 12,
    fontWeight: '800',
    textTransform: 'capitalize',
  },
  name: {
    ...typography.title,
    fontSize: 22,
    lineHeight: 28,
  },
  priceRow: {
    flexDirection: 'row',
    marginTop: spacing.sm,
  },
  priceBadge: {
    backgroundColor: colors.accent,
    paddingHorizontal: 12,
    paddingVertical: 5,
    borderRadius: radius.md,
  },
  price: {
    fontSize: 22,
    fontWeight: '900',
    color: colors.dark,
    letterSpacing: -0.5,
  },
  unavailablePill: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
    alignSelf: 'flex-start',
    backgroundColor: '#fee2e2',
    borderRadius: radius.full,
    paddingHorizontal: spacing.md,
    paddingVertical: 5,
    marginTop: spacing.md,
  },
  unavailableText: {
    color: colors.danger,
    fontSize: 12,
    fontWeight: '600',
  },
  divider: {
    height: 1,
    backgroundColor: colors.border,
    marginVertical: spacing.lg,
  },
  descLabel: {
    fontSize: 13,
    fontWeight: '800',
    color: colors.textMuted,
    textTransform: 'uppercase',
    letterSpacing: 0.8,
    marginBottom: spacing.sm,
  },
  description: {
    color: colors.text,
    fontSize: 15,
    lineHeight: 23,
  },
  footer: {
    position: 'absolute',
    left: 0,
    right: 0,
    bottom: 0,
    backgroundColor: colors.surface,
    borderTopWidth: 1,
    borderTopColor: colors.border,
    padding: spacing.md,
    paddingBottom: spacing.lg,
  },
  addError: {
    color: colors.danger,
    fontSize: 13.5,
    fontWeight: '600',
    textAlign: 'center',
    marginBottom: spacing.sm,
  },
  footerBtn: {
    ...shadow.button,
  },
});
